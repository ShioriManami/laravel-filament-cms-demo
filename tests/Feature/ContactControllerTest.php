<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\ContactAutoReplyMail;
use App\Mail\ContactReceivedMail;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    private array $validPayload = [
        'nombre' => 'Juan Pérez',
        'email' => 'juan@example.com',
        'telefono' => '5551234567',
        'mensaje' => 'Quiero información sobre sus servicios.',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('contact-form:127.0.0.1');
    }

    public function test_successful_contact_form_submission_stores_in_db(): void
    {
        Mail::fake();

        $response = $this->post(route('contacto.enviar'), $this->validPayload);

        $response->assertRedirect(route('contacto'));
        $response->assertSessionHas('contacto_exito', true);

        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'phone' => '5551234567',
            'message' => 'Quiero información sobre sus servicios.',
            'status' => 'new',
        ]);
    }

    public function test_successful_submission_sends_both_emails(): void
    {
        Mail::fake();

        $this->post(route('contacto.enviar'), $this->validPayload);

        Mail::assertSent(ContactAutoReplyMail::class, function (ContactAutoReplyMail $mail) {
            return $mail->hasTo('juan@example.com')
                && $mail->nombre === 'Juan Pérez';
        });

        Mail::assertSent(ContactReceivedMail::class, function (ContactReceivedMail $mail) {
            return $mail->submission->name === 'Juan Pérez';
        });
    }

    public function test_validation_fails_without_required_fields(): void
    {
        Mail::fake();

        $response = $this->post(route('contacto.enviar'), []);

        $response->assertSessionHasErrors(['nombre', 'email', 'mensaje']);

        $this->assertDatabaseCount('contact_submissions', 0);

        Mail::assertNothingSent();
    }

    public function test_validation_fails_with_invalid_email(): void
    {
        Mail::fake();

        $response = $this->post(route('contacto.enviar'), [
            'nombre' => 'Test',
            'email' => 'not-an-email',
            'mensaje' => 'Hola',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_rate_limiting_rejects_second_submission_within_window(): void
    {
        Mail::fake();

        $this->post(route('contacto.enviar'), $this->validPayload);

        $this->assertDatabaseCount('contact_submissions', 1);

        $response = $this->post(route('contacto.enviar'), $this->validPayload);

        $response->assertRedirect(route('contacto'));
        $response->assertSessionHasErrors('throttle');

        $this->assertDatabaseCount('contact_submissions', 1);
    }

    public function test_contact_submission_creates_record_with_correct_data(): void
    {
        Mail::fake();

        $this->post(route('contacto.enviar'), [
            'nombre' => 'María López',
            'email' => 'maria@example.com',
            'telefono' => null,
            'mensaje' => 'Consulta urgente.',
        ]);

        $submission = ContactSubmission::latest()->first();

        $this->assertNotNull($submission);
        $this->assertEquals('María López', $submission->name);
        $this->assertEquals('maria@example.com', $submission->email);
        $this->assertNull($submission->phone);
        $this->assertEquals('Consulta urgente.', $submission->message);
        $this->assertEquals('new', $submission->status);
        $this->assertEquals('127.0.0.1', $submission->ip_address);
    }

    public function test_telefono_is_optional(): void
    {
        Mail::fake();

        $payload = $this->validPayload;
        unset($payload['telefono']);

        $response = $this->post(route('contacto.enviar'), $payload);

        $response->assertRedirect(route('contacto'));
        $response->assertSessionHas('contacto_exito', true);

        $this->assertDatabaseCount('contact_submissions', 1);
    }
}
