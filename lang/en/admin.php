<?php

return [
    // Navigation Groups
    'nav' => [
        'cms' => 'CMS',
        'settings' => 'Settings',
    ],

    // Resources
    'pages' => [
        'label' => 'Page',
        'plural' => 'Pages',
        'fields' => [
            'title' => 'Title',
            'slug' => 'Slug',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'status' => 'Status',
            'updated_at' => 'Last Updated',
        ],
        'statuses' => [
            'draft' => 'Draft',
            'published' => 'Published',
        ],
        'actions' => [
            'preview' => 'Preview',
        ],
        'helpers' => [
            'slug' => 'Auto-generated from title. Do not modify.',
        ],
        'seo_section' => 'SEO (Optional)',
    ],

    'sections' => [
        'label' => 'Section',
        'plural' => 'Sections',
        'fields' => [
            'page' => 'Page',
            'type' => 'Type',
            'slug' => 'Slug',
            'heading' => 'Heading',
            'subheading' => 'Subheading',
            'sort_order' => 'Sort Order',
            'is_visible' => 'Visible',
            'status' => 'Status',
        ],
        'helpers' => [
            'slug' => 'Internal identifier. Auto-generated.',
            'sort_order' => 'Lower number = appears first',
        ],
        'table' => [
            'items_count' => 'Items',
        ],
        'types' => [
            'hero_carousel' => 'Hero Carousel',
            'hero_simple' => 'Hero Simple',
            'service_cards' => 'Service Cards',
            'feature_cards' => 'Feature Cards',
            'stat_counters' => 'Stat Counters',
            'text_blocks' => 'Text Blocks',
            'permits' => 'Permits & Certifications',
            'permit_federal' => 'Federal Permit',
            'registros_oficiales' => 'Official Registrations',
            'iso_certifications' => 'ISO Certifications',
            'map_points' => 'Map Points',
            'zone_cards' => 'Zone Cards',
            'cta' => 'Call to Action',
            'contact_info' => 'Contact Information',
            'contact_form' => 'Contact Form',
            'logo_carousel' => 'Logo Carousel',
            'client_logos' => 'Client Logos',
            'mision_vision_valores' => 'Mission, Vision & Values',
            'service_grid' => 'Service Grid',
            'por_que_elegirnos' => 'Why Choose Us',
            'testimonials' => 'Testimonials',
            'gallery' => 'Gallery',
            'faq' => 'FAQ',
            'timeline' => 'Timeline',
            'team' => 'Team',
        ],
    ],

    'section_items' => [
        'label' => 'Section Item',
        'plural' => 'Section Items',
        'fields' => [
            'section' => 'Section',
            'content' => 'Content',
            'sort_order' => 'Sort Order',
            'is_visible' => 'Visible',
            'status' => 'Status',
            'content_key' => 'Key',
            'content_value' => 'Value',
            'updated_at' => 'Last Updated',
        ],
        'statuses' => [
            'draft' => 'Draft',
            'published' => 'Published',
        ],
        'table' => [
            'page' => 'Page',
            'summary' => 'Summary',
            'identifier' => 'Content',
        ],
        'content_groups' => [
            'hero' => 'Hero Content',
            'stat' => 'Statistic',
            'service' => 'Service',
            'feature' => 'Feature',
            'logo' => 'Client Logo',
            'map' => 'Map Point',
            'permit' => 'Permit / Certification',
            'mission_vision' => 'Mission / Vision / Values',
            'cta' => 'Call to Action',
            'why_us' => 'Why Choose Us',
            'testimonial' => 'Testimonial',
            'faq' => 'FAQ',
            'timeline' => 'Timeline',
            'team' => 'Team Member',
            'gallery' => 'Gallery Image',
        ],
        'content_fields' => [
            'stat_value' => 'Numeric Value',
            'stat_label' => 'Label',
            'title' => 'Title',
            'description' => 'Description',
            'item_type' => 'Item Type',
            'logo_name' => 'Logo Name',
            'logo_path' => 'Logo Path',
            'state_name' => 'State Name',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'office_description' => 'Office Description',
            'permit_number' => 'Permit Number',
            'text' => 'Text',
            'value_name' => 'Value Name',
            'button_text' => 'Button Text',
            'button_label' => 'Button Label',
            'button_url' => 'Button URL',
            'author_name' => 'Author Name',
            'author_role' => 'Author Role',
            'question' => 'Question',
            'answer' => 'Answer',
            'year' => 'Year',
            'member_name' => 'Name',
            'member_role' => 'Role',
            'member_photo' => 'Photo',
            'member_bio' => 'Biography',
            'image_path' => 'Image Path',
            'image_alt' => 'Alt Text',
            'image_source' => 'How do you want to add the image?',
            'image_upload' => 'Upload image',
            'image_existing' => 'Choose existing image',
            'logo_upload' => 'Upload logo',
            'logo_existing' => 'Choose existing logo',
        ],
        'content_helpers' => [
            'stat_value' => 'E.g.: 110, 11524, 24/7',
            'logo_path' => 'E.g.: /assets/marcas/logo.svg',
            'office_description' => 'E.g.: Regional Office North',
            'button_url' => 'E.g.: /contact',
            'member_photo' => 'E.g.: /assets/team/photo.jpg',
            'image_path' => 'E.g.: /assets/gallery/image.jpg',
        ],
        'content_options' => [
            'slide' => 'Carousel Image',
            'stat' => 'Statistic',
            'upload_new' => 'Upload new',
            'choose_existing' => 'Choose existing',
            'feature' => 'Feature',
            'logo' => 'Logo',
            'permit' => 'Permit',
            'registration' => 'Registration',
            'iso' => 'ISO',
            'mision' => 'Mission',
            'vision' => 'Vision',
            'valor' => 'Value',
        ],
    ],

    'site_settings' => [
        'label' => 'Site Setting',
        'plural' => 'Site Settings',
        'fields' => [
            'group' => 'Group',
            'key' => 'Key',
            'value' => 'Value',
            'type' => 'Type',
            'description' => 'Description',
            'updated_at' => 'Last Updated',
            'value_helper' => 'Stored as JSON. For simple text, enter the value directly.',
        ],
        'helpers' => [
            'key' => 'Unique identifier for this setting. E.g.: brand_name, email, phone.',
        ],
        'groups' => [
            'general' => 'General',
            'contact' => 'Contact',
            'social' => 'Social Media',
            'footer' => 'Footer',
        ],
        'social_fields' => [
            'platform' => 'Platform',
            'platform_helper' => 'Social network name in lowercase (e.g.: facebook, instagram, tiktok, youtube)',
            'url' => 'Profile URL',
            'url_helper' => 'E.g.: https://facebook.com/yourpage — leave empty to hide',
            'icon' => 'Custom Icon (optional)',
            'icon_helper' => 'Upload an SVG or PNG if the social network has no built-in icon. If empty, the built-in icon is used.',
        ],
        'types' => [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'image' => 'Image',
            'json' => 'JSON',
            'boolean' => 'Boolean',
        ],
        'key_descriptions' => [
            'brand_name' => 'Brand name',
            'email' => 'Contact email',
            'phone' => 'Phone number',
            'address' => 'Address',
            'whatsapp' => 'WhatsApp number',
            'schedule' => 'Business hours',
            'facebook' => 'Facebook URL',
            'instagram' => 'Instagram URL',
            'linkedin' => 'LinkedIn URL',
            'footer_description' => 'Footer description',
            'copyright' => 'Copyright text',
        ],
    ],

    'navigation_items' => [
        'label' => 'Navigation Item',
        'plural' => 'Navigation Items',
        'fields' => [
            'label' => 'Label',
            'url' => 'URL',
            'target' => 'Target',
            'sort_order' => 'Sort Order',
            'is_active' => 'Active',
        ],
        'targets' => [
            '_self' => 'Same window',
            '_blank' => 'New window',
        ],
    ],

    'contact_submissions' => [
        'label' => 'Contact Submission',
        'plural' => 'Contact Submissions',
        'fields' => [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'message' => 'Message',
            'status' => 'Status',
            'ip_address' => 'IP Address',
            'created_at' => 'Date',
        ],
        'statuses' => [
            'new' => 'New',
            'read' => 'Read',
            'replied' => 'Replied',
        ],
        'actions' => [
            'mark_read' => 'Mark as Read',
            'mark_replied' => 'Mark as Replied',
            'export_csv' => 'Export CSV',
        ],
        'csv' => [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'message' => 'Message',
            'status' => 'Status',
            'ip' => 'IP',
            'date' => 'Date',
        ],
    ],

    // Dashboard
    'dashboard' => [
        'total_pages' => 'Total Pages',
        'pages_desc' => 'Pages in the CMS',
        'total_sections' => 'Total Sections',
        'sections_desc' => 'Content sections',
        'new_submissions' => 'New Submissions',
        'submissions_desc' => 'Unread contact messages',
        'nav_items' => 'Navigation Items',
        'navigation_items' => 'Navigation Items',
        'nav_desc' => 'Menu items configured',
        'navigation_desc' => 'Menu items configured',
    ],

    // Preview Widget
    'preview' => [
        'widget_title' => 'Site Preview',
        'widget_desc' => 'Open any page to see how it currently looks, including draft content.',
    ],

    // Common
    'common' => [
        'draft' => 'Draft',
        'published' => 'Published',
        'yes' => 'Yes',
        'no' => 'No',
    ],

    // Tutorial
    'tutorial' => [
        'nav_group' => 'Help',
        'nav_label' => 'User Guide',
        'title' => 'CMS User Guide',
        'welcome_title' => 'Welcome to the Lumen Agency CMS',
        'welcome_desc' => 'This guide will teach you how to manage all the website content.',

        'dashboard' => [
            'title' => 'Dashboard',
            'subtitle' => 'System overview',
            'content' => '<p>The <strong>Dashboard</strong> is the first thing you see when logging in. It shows quick statistics:</p>
                <ul>
                    <li><strong>Total Pages</strong> — How many pages the site has</li>
                    <li><strong>Total Sections</strong> — Content sections within each page</li>
                    <li><strong>New Submissions</strong> — Unread contact messages</li>
                    <li><strong>Navigation Items</strong> — Main menu links</li>
                </ul>
                <p>The dashboard also includes a <strong>Site Preview</strong> widget with direct links to each page so you can see how it looks in real time, including draft content.</p>',
        ],

        'pages' => [
            'title' => 'Pages',
            'subtitle' => 'Create and manage site pages',
            'content' => '<p><strong>Pages</strong> are the main views of the site. You can create new pages from the CMS and each one will be accessible at its own URL.</p>
                <h4>Important fields:</h4>
                <ul>
                    <li><strong>Title</strong> — The page name</li>
                    <li><strong>Slug</strong> — The page URL. Auto-generated from the title and <strong>cannot be edited</strong>. Example: "About Us" → <code>/about-us</code></li>
                    <li><strong>Status</strong> — Defaults to <em>Published</em>. Change to <em>Draft</em> to hide the page from the public</li>
                </ul>
                <h4>SEO (collapsible section):</h4>
                <p>Meta Title and Meta Description fields are inside a collapsible section called <strong>"SEO (Optional)"</strong>. Click to expand it.</p>
                <ul>
                    <li><strong>Meta Title</strong> — What appears in the browser tab and Google</li>
                    <li><strong>Meta Description</strong> — The description Google shows in search results</li>
                </ul>
                <h4>Preview:</h4>
                <p>When editing a page, you have a <strong>"Preview"</strong> button that opens the page in a new tab so you can see how it looks without leaving the panel.</p>
                <h4>New pages:</h4>
                <p>You can create new pages from the CMS. Each new page automatically gets a generic layout and is accessible at <code>/{slug}</code>. Each section type renders with its own design (cards, hero, CTA, stats, etc.).</p>',
        ],

        'sections' => [
            'title' => 'Sections',
            'subtitle' => 'The parts that make up each page',
            'content' => '<p>Each page is divided into <strong>Sections</strong>. For example, the Home page has: Hero, Services, Why Choose Us, Permits, Presence, and CTA.</p>
                <h4>Important fields:</h4>
                <ul>
                    <li><strong>Page</strong> — Which page this section belongs to</li>
                    <li><strong>Type</strong> — Defines the section layout. Types have human-readable names: <em>Hero Carousel</em>, <em>Service Cards</em>, <em>Map Points</em>, <em>Call to Action</em>, etc.</li>
                    <li><strong>Slug</strong> — Internal identifier. Auto-generated, not editable</li>
                    <li><strong>Heading & Subheading</strong> — Grouped together in the form. The heading is the main title of the section and the subheading is the secondary text below it</li>
                    <li><strong>Sort Order</strong> — Number that defines position. <em>Lower number = appears first</em></li>
                    <li><strong>Visible</strong> — Show or hide the section without deleting it</li>
                </ul>
                <h4>In the table:</h4>
                <p>The sections table shows an <strong>"Items"</strong> column indicating how many items each section has, so you can tell at a glance which ones have content.</p>
                <p>💡 <strong>Tip:</strong> Use the visibility toggle to temporarily hide a section without deleting it.</p>',
        ],

        'section_items' => [
            'title' => 'Section Items',
            'subtitle' => 'The content inside each section',
            'content' => '<p><strong>Items</strong> are the individual data pieces within a section. For example, each service card or each carousel image is an item.</p>
                <h4>Dynamic forms:</h4>
                <p>There are no more generic key-value pairs. Now, when you select a <strong>Section</strong>, the form shows specific fields based on the section type:</p>
                <ul>
                    <li><strong>Hero Carousel</strong> — Choose between <em>"Carousel Image"</em> (upload image) or <em>"Statistic"</em> (numeric value + label)</li>
                    <li><strong>Service / Feature Cards</strong> — Title + Description</li>
                    <li><strong>Client Logos</strong> — Logo name + upload logo or choose an existing one</li>
                    <li><strong>Map Points</strong> — Name + Latitude + Longitude + Description</li>
                    <li><strong>Permits & Certifications</strong> — Type (Permit, Registration, ISO) + Title + Description</li>
                    <li><strong>Call to Action (CTA)</strong> — Button text + Button URL</li>
                    <li><strong>Mission, Vision & Values</strong> — Type (Mission, Vision, Value) + Title + Description</li>
                    <li><strong>Testimonials</strong> — Text + Author name + Author role</li>
                    <li><strong>FAQ</strong> — Question + Answer</li>
                    <li><strong>Timeline</strong> — Year + Title + Description</li>
                    <li><strong>Team</strong> — Name + Role + Photo + Biography</li>
                    <li><strong>Gallery</strong> — Upload image or choose existing + Alt text</li>
                </ul>
                <h4>Images:</h4>
                <p>In image fields, you can choose between <strong>"Upload new"</strong> or <strong>"Choose existing"</strong>. This applies to hero images, logos, and gallery items alike.</p>
                <h4>In the table:</h4>
                <p>The table shows a <strong>"Content"</strong> column that identifies each item (title, name, value, etc.) so you can find them quickly without opening each one.</p>',
        ],

        'site_settings' => [
            'title' => 'Site Settings',
            'subtitle' => 'General data, contact, social media, and footer',
            'content' => '<p><strong>Settings</strong> contain global data that appears across the entire site.</p>
                <h4>Available groups:</h4>
                <p>Each setting belongs to a group shown as a <strong>colored badge</strong> in the table:</p>
                <ul>
                    <li><strong>General</strong> — Company name, brand</li>
                    <li><strong>Contact</strong> — Email, phone, address, hours, WhatsApp</li>
                    <li><strong>Social Media</strong> — Facebook, Instagram, LinkedIn, TikTok, YouTube links, etc.</li>
                    <li><strong>Footer</strong> — Footer description, copyright text</li>
                </ul>
                <h4>Form details:</h4>
                <ul>
                    <li>The <strong>description</strong> for each key is shown automatically below the field</li>
                    <li>The <strong>Type</strong> field is hidden (always text)</li>
                </ul>
                <p>💡 <strong>Tip:</strong> Settings changes are reflected immediately on the site.</p>',
        ],

        'social_media' => [
            'title' => 'Social Media',
            'subtitle' => 'Add and configure the site\'s social networks',
            'content' => '<p>Social networks are managed from <strong>Site Settings</strong> using the <strong>"Social Media"</strong> group.</p>
                <h4>How to add a social network:</h4>
                <ol>
                    <li>Create a new setting with the <strong>"Social Media"</strong> group</li>
                    <li><strong>Key</strong> = platform name in lowercase (e.g.: <code>facebook</code>, <code>instagram</code>, <code>tiktok</code>, <code>youtube</code>)</li>
                    <li><strong>Value</strong> = profile URL (e.g.: <code>https://facebook.com/yourpage</code>). Leave empty to hide the social network</li>
                    <li><strong>Icon</strong> (optional) = Upload a custom SVG for platforms without a built-in icon</li>
                </ol>
                <h4>Built-in icons:</h4>
                <p>The site has built-in icons for: <strong>Facebook, Instagram, LinkedIn, X/Twitter, YouTube, TikTok, WhatsApp, Telegram, and Threads</strong>. For these platforms you don\'t need to upload an icon.</p>
                <p>💡 <strong>Tip:</strong> If a social network has no built-in icon, you can upload a custom SVG or PNG file.</p>',
        ],

        'navigation' => [
            'title' => 'Navigation',
            'subtitle' => 'Manage the main site menu',
            'content' => '<p><strong>Navigation Items</strong> are the links in the site\'s main menu.</p>
                <h4>Fields:</h4>
                <ul>
                    <li><strong>Label</strong> — The text displayed in the menu</li>
                    <li><strong>URL</strong> — Where the link goes (example: <code>/about</code>)</li>
                    <li><strong>Target</strong> — "Same window" or "New window"</li>
                    <li><strong>Sort Order</strong> — Position in the menu (1 = first)</li>
                    <li><strong>Active</strong> — Works as a visibility toggle: active = visible, inactive = hidden</li>
                </ul>
                <p>Navigation changes are <strong>reflected immediately</strong> on the site. No additional steps needed.</p>',
        ],

        'contact' => [
            'title' => 'Contact Submissions',
            'subtitle' => 'View and manage received messages',
            'content' => '<p>All messages sent from the site\'s contact form appear here.</p>
                <h4>Available actions:</h4>
                <ul>
                    <li><strong>View</strong> — Read the full message</li>
                    <li><strong>Mark as Read</strong> — Changes status to "Read"</li>
                    <li><strong>Mark as Replied</strong> — Indicates it has been answered</li>
                    <li><strong>Export CSV</strong> — Download all messages as an Excel/CSV file</li>
                </ul>
                <p>💡 <strong>Tip:</strong> Use filters to see only new, read, or replied messages.</p>',
        ],

        'preview' => [
            'title' => 'Preview',
            'subtitle' => 'View the site directly from the panel',
            'content' => '<p>The CMS offers several ways to preview the site:</p>
                <h4>From page editing:</h4>
                <p>When editing any page, you have a <strong>"Preview"</strong> button that opens the page in a new tab. No need to type the URL manually.</p>
                <h4>From the dashboard:</h4>
                <p>The <strong>"Site Preview"</strong> widget on the dashboard shows direct links to each published page, including draft content if you are logged in.</p>
                <h4>Draft mode:</h4>
                <ol>
                    <li>Make sure you are logged in as an administrator</li>
                    <li>Draft content is automatically visible to logged-in administrators</li>
                    <li>Site visitors only see published content</li>
                </ol>',
        ],

        'language' => [
            'title' => 'Change Language',
            'subtitle' => 'Spanish and English available',
            'content' => '<p>The admin panel is available in <strong>Spanish</strong> and <strong>English</strong>.</p>
                <h4>How to change:</h4>
                <ol>
                    <li>Click on your username (top right)</li>
                    <li>Select <strong>"English"</strong> or <strong>"Español"</strong></li>
                </ol>
                <p>The language is saved in your session — each user can use their preferred language.</p>',
        ],

        'tips' => [
            'title' => 'Tips and Best Practices',
            'subtitle' => 'What you should and should not do',
            'content' => '<h4>✅ Best practices:</h4>
                <ul>
                    <li>Use "Draft" to prepare content before publishing</li>
                    <li>Check the site after each change using the <strong>Preview</strong> button</li>
                    <li>Export contact messages periodically as a backup</li>
                    <li>Use the <strong>visibility toggle</strong> to temporarily hide sections without deleting them</li>
                    <li>You can add social networks from <strong>Site Settings &gt; Social Media</strong></li>
                    <li>Upload images for the hero carousel from <strong>Section Items</strong></li>
                </ul>
                <h4>❌ Avoid:</h4>
                <ul>
                    <li><strong>Do not delete main pages</strong> (Home, About, Services, Contact) — the site will stop working properly</li>
                    <li><strong>Do not set all pages to draft</strong> — the site will show 404 errors</li>
                    <li><strong>Do not delete sections if unsure</strong> — use the visibility toggle instead</li>
                </ul>',
        ],
    ],
];
