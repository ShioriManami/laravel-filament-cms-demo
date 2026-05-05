<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Mensaje de Contacto</title>
</head>
<body style="margin: 0; padding: 0; background-color: #e5e7eb; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width: 600px; width: 100%; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #0284c7; padding: 24px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 22px; font-weight: 600;">Nuevo Mensaje de Contacto</h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="background-color: #ffffff; padding: 30px;">
                            <p style="margin: 0 0 20px; color: #374151; font-size: 15px; line-height: 1.5;">
                                Se ha recibido un nuevo mensaje de contacto:
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; color: #6b7280; font-size: 14px; width: 120px; vertical-align: top;">Nombre</td>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; color: #111827; font-size: 14px; vertical-align: top;">{{ $submission->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; color: #6b7280; font-size: 14px; vertical-align: top;">Email</td>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; color: #111827; font-size: 14px; vertical-align: top;">
                                        <a href="mailto:{{ $submission->email }}" style="color: #0284c7; text-decoration: none;">{{ $submission->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; color: #6b7280; font-size: 14px; vertical-align: top;">Tel&eacute;fono</td>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; color: #111827; font-size: 14px; vertical-align: top;">{{ $submission->phone ?? 'No proporcionado' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; color: #6b7280; font-size: 14px; vertical-align: top;">Mensaje</td>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; color: #111827; font-size: 14px; line-height: 1.5; vertical-align: top;">{{ $submission->message }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; font-weight: 700; color: #6b7280; font-size: 14px; vertical-align: top;">Fecha</td>
                                    <td style="padding: 12px 10px; border-bottom: 1px solid #e5e7eb; color: #111827; font-size: 14px; vertical-align: top;">{{ $submission->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 10px; font-weight: 700; color: #6b7280; font-size: 14px; vertical-align: top;">IP</td>
                                    <td style="padding: 12px 10px; color: #111827; font-size: 14px; vertical-align: top;">{{ $submission->ip_address }}</td>
                                </tr>
                            </table>

                            <div style="text-align: center; margin-top: 28px;">
                                <a href="{{ url('/admin/contact-submissions') }}" style="display: inline-block; background-color: #0284c7; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 6px; font-size: 14px; font-weight: 600;">Ver en el panel</a>
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #f3f4f6; padding: 20px 30px; text-align: center;">
                            <p style="margin: 0 0 4px; color: #6b7280; font-size: 13px;">Lumen Agency - Panel de Administraci&oacute;n</p>
                            <p style="margin: 0; color: #9ca3af; font-size: 12px;">Este es un mensaje autom&aacute;tico del sistema CMS.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
