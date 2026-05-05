<?php

return [
    // Navigation Groups
    'nav' => [
        'cms' => 'CMS',
        'settings' => 'Configuración',
    ],

    // Resources
    'pages' => [
        'label' => 'Página',
        'plural' => 'Páginas',
        'fields' => [
            'title' => 'Título',
            'slug' => 'Slug',
            'meta_title' => 'Meta Título',
            'meta_description' => 'Meta Descripción',
            'status' => 'Estado',
            'updated_at' => 'Última Actualización',
        ],
        'statuses' => [
            'draft' => 'Borrador',
            'published' => 'Publicado',
        ],
        'actions' => [
            'preview' => 'Vista Previa',
        ],
        'helpers' => [
            'slug' => 'Se genera automáticamente a partir del título. No modificar.',
        ],
        'seo_section' => 'SEO (Opcional)',
    ],

    'sections' => [
        'label' => 'Sección',
        'plural' => 'Secciones',
        'fields' => [
            'page' => 'Página',
            'type' => 'Tipo',
            'slug' => 'Slug',
            'heading' => 'Encabezado',
            'subheading' => 'Subtítulo',
            'sort_order' => 'Orden',
            'is_visible' => 'Visible',
            'status' => 'Estado',
        ],
        'helpers' => [
            'slug' => 'Identificador interno. Se genera automáticamente.',
            'sort_order' => 'Número más bajo = aparece primero',
        ],
        'table' => [
            'items_count' => 'Elementos',
        ],
        'types' => [
            'hero_carousel' => 'Hero con Carrusel',
            'hero_simple' => 'Hero Simple',
            'service_cards' => 'Tarjetas de Servicio',
            'feature_cards' => 'Tarjetas de Características',
            'stat_counters' => 'Contadores Estadísticos',
            'text_blocks' => 'Bloques de Texto',
            'permits' => 'Permisos y Certificaciones',
            'permit_federal' => 'Permiso Federal',
            'registros_oficiales' => 'Registros Oficiales',
            'iso_certifications' => 'Certificaciones ISO',
            'map_points' => 'Puntos del Mapa',
            'zone_cards' => 'Tarjetas de Zona',
            'cta' => 'Llamado a la Acción',
            'contact_info' => 'Información de Contacto',
            'contact_form' => 'Formulario de Contacto',
            'logo_carousel' => 'Carrusel de Logos',
            'client_logos' => 'Logos de Clientes',
            'mision_vision_valores' => 'Misión, Visión y Valores',
            'service_grid' => 'Grilla de Servicios',
            'por_que_elegirnos' => '¿Por Qué Elegirnos?',
            'testimonials' => 'Testimonios',
            'gallery' => 'Galería',
            'faq' => 'Preguntas Frecuentes',
            'timeline' => 'Línea de Tiempo',
            'team' => 'Equipo',
        ],
    ],

    'section_items' => [
        'label' => 'Elemento de Sección',
        'plural' => 'Elementos de Sección',
        'fields' => [
            'section' => 'Sección',
            'content' => 'Contenido',
            'sort_order' => 'Orden',
            'is_visible' => 'Visible',
            'status' => 'Estado',
            'content_key' => 'Clave',
            'content_value' => 'Valor',
            'updated_at' => 'Última Actualización',
        ],
        'statuses' => [
            'draft' => 'Borrador',
            'published' => 'Publicado',
        ],
        'table' => [
            'page' => 'Página',
            'summary' => 'Resumen',
            'identifier' => 'Contenido',
        ],
        'content_groups' => [
            'hero' => 'Contenido del Hero',
            'stat' => 'Estadística',
            'service' => 'Servicio',
            'feature' => 'Característica',
            'logo' => 'Logo de Cliente',
            'map' => 'Punto del Mapa',
            'permit' => 'Permiso / Certificación',
            'mission_vision' => 'Misión / Visión / Valores',
            'cta' => 'Llamado a la Acción',
            'why_us' => 'Por Qué Elegirnos',
            'testimonial' => 'Testimonio',
            'faq' => 'Pregunta Frecuente',
            'timeline' => 'Línea de Tiempo',
            'team' => 'Miembro del Equipo',
            'gallery' => 'Imagen de Galería',
        ],
        'content_fields' => [
            'stat_value' => 'Valor Numérico',
            'stat_label' => 'Etiqueta',
            'title' => 'Título',
            'description' => 'Descripción',
            'item_type' => 'Tipo de Elemento',
            'logo_name' => 'Nombre del Logo',
            'logo_path' => 'Ruta del Logo',
            'state_name' => 'Nombre del Estado',
            'latitude' => 'Latitud',
            'longitude' => 'Longitud',
            'office_description' => 'Descripción de Oficina',
            'permit_number' => 'Número de Permiso',
            'text' => 'Texto',
            'value_name' => 'Nombre del Valor',
            'button_text' => 'Texto del Botón',
            'button_label' => 'Etiqueta del Botón',
            'button_url' => 'URL del Botón',
            'author_name' => 'Nombre del Autor',
            'author_role' => 'Cargo del Autor',
            'question' => 'Pregunta',
            'answer' => 'Respuesta',
            'year' => 'Año',
            'member_name' => 'Nombre',
            'member_role' => 'Cargo',
            'member_photo' => 'Foto',
            'member_bio' => 'Biografía',
            'image_path' => 'Ruta de Imagen',
            'image_alt' => 'Texto Alternativo',
            'image_source' => '¿Cómo querés agregar la imagen?',
            'image_upload' => 'Subir imagen',
            'image_existing' => 'Elegir imagen existente',
            'logo_upload' => 'Subir logo',
            'logo_existing' => 'Elegir logo existente',
        ],
        'content_helpers' => [
            'stat_value' => 'Ej: 110, 11524, 24/7',
            'logo_path' => 'Ej: /assets/marcas/logo.svg',
            'office_description' => 'Ej: Oficina Regional Norte',
            'button_url' => 'Ej: /contacto',
            'member_photo' => 'Ej: /assets/team/foto.jpg',
            'image_path' => 'Ej: /assets/hero/imagen.png o /assets/gallery/imagen.jpg',
        ],
        'content_options' => [
            'slide' => 'Imagen del Carrusel',
            'stat' => 'Estadística',
            'upload_new' => 'Subir nueva',
            'choose_existing' => 'Elegir existente',
            'feature' => 'Característica',
            'logo' => 'Logo',
            'permit' => 'Permiso',
            'registration' => 'Registro',
            'iso' => 'ISO',
            'mision' => 'Misión',
            'vision' => 'Visión',
            'valor' => 'Valor',
        ],
    ],

    'site_settings' => [
        'label' => 'Configuración del Sitio',
        'plural' => 'Configuraciones del Sitio',
        'fields' => [
            'group' => 'Grupo',
            'key' => 'Clave',
            'value' => 'Valor',
            'type' => 'Tipo',
            'description' => 'Descripción',
            'updated_at' => 'Última Actualización',
            'value_helper' => 'Se almacena como JSON. Para texto simple, ingresá el valor directamente.',
        ],
        'helpers' => [
            'key' => 'Identificador único de esta configuración. Ej: brand_name, email, phone.',
        ],
        'groups' => [
            'general' => 'General',
            'contact' => 'Contacto',
            'social' => 'Redes Sociales',
            'footer' => 'Pie de Página',
        ],
        'social_fields' => [
            'platform' => 'Plataforma',
            'platform_helper' => 'Nombre de la red social en minúsculas (ej: facebook, instagram, tiktok, youtube)',
            'url' => 'URL del Perfil',
            'url_helper' => 'Ej: https://facebook.com/tupagina — dejá vacío para ocultar',
            'icon' => 'Ícono Personalizado (opcional)',
            'icon_helper' => 'Subí un SVG o PNG si la red social no tiene ícono predefinido. Si no subís nada, se usa el ícono integrado.',
        ],
        'types' => [
            'text' => 'Texto',
            'textarea' => 'Área de Texto',
            'image' => 'Imagen',
            'json' => 'JSON',
            'boolean' => 'Booleano',
        ],
        'key_descriptions' => [
            'brand_name' => 'Nombre de la marca',
            'email' => 'Email de contacto',
            'phone' => 'Teléfono',
            'address' => 'Dirección',
            'whatsapp' => 'Número de WhatsApp',
            'schedule' => 'Horario de atención',
            'facebook' => 'URL de Facebook',
            'instagram' => 'URL de Instagram',
            'linkedin' => 'URL de LinkedIn',
            'footer_description' => 'Descripción del pie de página',
            'copyright' => 'Texto de copyright',
        ],
    ],

    'navigation_items' => [
        'label' => 'Elemento de Navegación',
        'plural' => 'Elementos de Navegación',
        'fields' => [
            'label' => 'Etiqueta',
            'url' => 'URL',
            'target' => 'Destino',
            'sort_order' => 'Orden',
            'is_active' => 'Activo',
        ],
        'targets' => [
            '_self' => 'Misma ventana',
            '_blank' => 'Nueva ventana',
        ],
    ],

    'contact_submissions' => [
        'label' => 'Mensaje de Contacto',
        'plural' => 'Mensajes de Contacto',
        'fields' => [
            'name' => 'Nombre',
            'email' => 'Email',
            'phone' => 'Teléfono',
            'message' => 'Mensaje',
            'status' => 'Estado',
            'ip_address' => 'Dirección IP',
            'created_at' => 'Fecha',
        ],
        'statuses' => [
            'new' => 'Nuevo',
            'read' => 'Leído',
            'replied' => 'Respondido',
        ],
        'actions' => [
            'mark_read' => 'Marcar como Leído',
            'mark_replied' => 'Marcar como Respondido',
            'export_csv' => 'Exportar CSV',
        ],
        'csv' => [
            'name' => 'Nombre',
            'email' => 'Email',
            'phone' => 'Teléfono',
            'message' => 'Mensaje',
            'status' => 'Estado',
            'ip' => 'IP',
            'date' => 'Fecha',
        ],
    ],

    // Dashboard
    'dashboard' => [
        'total_pages' => 'Total de Páginas',
        'pages_desc' => 'Páginas en el CMS',
        'total_sections' => 'Total de Secciones',
        'sections_desc' => 'Secciones de contenido',
        'new_submissions' => 'Nuevos Mensajes',
        'submissions_desc' => 'Mensajes sin leer',
        'nav_items' => 'Elementos de Navegación',
        'navigation_items' => 'Elementos de Navegación',
        'nav_desc' => 'Items de menú configurados',
        'navigation_desc' => 'Items de menú configurados',
    ],

    // Preview Widget
    'preview' => [
        'widget_title' => 'Vista Previa del Sitio',
        'widget_desc' => 'Abrí cualquier página para ver cómo se ve actualmente, incluyendo contenido en borrador.',
    ],

    // Common
    'common' => [
        'draft' => 'Borrador',
        'published' => 'Publicado',
        'yes' => 'Sí',
        'no' => 'No',
    ],

    // Tutorial
    'tutorial' => [
        'nav_group' => 'Ayuda',
        'nav_label' => 'Guía de Uso',
        'title' => 'Guía de Uso del CMS',
        'welcome_title' => 'Bienvenido al CMS de Lumen Agency',
        'welcome_desc' => 'Esta guía te enseñará a administrar todo el contenido del sitio web.',

        'dashboard' => [
            'title' => 'Panel Principal',
            'subtitle' => 'Vista general del sistema',
            'content' => '<p>El <strong>Panel Principal</strong> es lo primero que ves al iniciar sesión. Muestra estadísticas rápidas:</p>
                <ul>
                    <li><strong>Total de Páginas</strong> — Cuántas páginas tiene el sitio</li>
                    <li><strong>Total de Secciones</strong> — Las secciones de contenido dentro de cada página</li>
                    <li><strong>Nuevos Mensajes</strong> — Mensajes de contacto sin leer</li>
                    <li><strong>Elementos de Navegación</strong> — Links del menú principal</li>
                </ul>
                <p>Además, el panel incluye un widget de <strong>Vista Previa del Sitio</strong> con enlaces directos a cada página para que puedas ver cómo se ve en tiempo real, incluyendo contenido en borrador.</p>',
        ],

        'pages' => [
            'title' => 'Páginas',
            'subtitle' => 'Crear y administrar las páginas del sitio',
            'content' => '<p>Las <strong>Páginas</strong> son las vistas principales del sitio. Podés crear nuevas páginas desde el CMS y cada una será accesible en su propia URL.</p>
                <h4>Campos importantes:</h4>
                <ul>
                    <li><strong>Título</strong> — El nombre de la página</li>
                    <li><strong>Slug</strong> — La URL de la página. Se genera automáticamente a partir del título y <strong>no se puede editar</strong>. Ejemplo: "Nosotros" → <code>/nosotros</code></li>
                    <li><strong>Estado</strong> — Por defecto es <em>Publicado</em>. Cambialo a <em>Borrador</em> para ocultar la página del público</li>
                </ul>
                <h4>SEO (sección colapsable):</h4>
                <p>Los campos de Meta Título y Meta Descripción están dentro de una sección colapsable llamada <strong>"SEO (Opcional)"</strong>. Hacé click para expandirla.</p>
                <ul>
                    <li><strong>Meta Título</strong> — Lo que aparece en la pestaña del navegador y en Google</li>
                    <li><strong>Meta Descripción</strong> — La descripción que muestra Google en los resultados de búsqueda</li>
                </ul>
                <h4>Vista Previa:</h4>
                <p>Al editar una página, tenés un botón <strong>"Vista Previa"</strong> que abre la página en una nueva pestaña para que veas cómo se ve sin salir del panel.</p>
                <h4>Páginas nuevas:</h4>
                <p>Podés crear nuevas páginas desde el CMS. Cada nueva página obtiene automáticamente un diseño genérico y es accesible en <code>/{slug}</code>. Cada tipo de sección se renderiza con su propio diseño (tarjetas, hero, CTA, estadísticas, etc.).</p>',
        ],

        'sections' => [
            'title' => 'Secciones',
            'subtitle' => 'Las partes que componen cada página',
            'content' => '<p>Cada página está dividida en <strong>Secciones</strong>. Por ejemplo, la página de Inicio tiene: Hero, Servicios, Elegirnos, Permisos, Presencia y CTA.</p>
                <h4>Campos importantes:</h4>
                <ul>
                    <li><strong>Página</strong> — A qué página pertenece esta sección</li>
                    <li><strong>Tipo</strong> — Define el diseño de la sección. Los tipos tienen nombres descriptivos en español: <em>Hero con Carrusel</em>, <em>Tarjetas de Servicio</em>, <em>Puntos del Mapa</em>, <em>Llamado a la Acción</em>, etc.</li>
                    <li><strong>Slug</strong> — Identificador interno. Se genera automáticamente, no es editable</li>
                    <li><strong>Encabezado y Subtítulo</strong> — Están agrupados juntos en el formulario. El encabezado es el título principal de la sección y el subtítulo es el texto secundario debajo</li>
                    <li><strong>Orden</strong> — Número que define la posición. <em>Número más bajo = aparece primero</em></li>
                    <li><strong>Visible</strong> — Mostrar u ocultar la sección sin eliminarla</li>
                </ul>
                <h4>En la tabla:</h4>
                <p>La tabla de secciones muestra una columna <strong>"Elementos"</strong> que indica cuántos elementos tiene cada sección, para que sepas de un vistazo cuáles tienen contenido.</p>
                <p>💡 <strong>Tip:</strong> Usá el toggle de visibilidad para ocultar temporalmente una sección sin eliminarla.</p>',
        ],

        'section_items' => [
            'title' => 'Elementos de Sección',
            'subtitle' => 'El contenido dentro de cada sección',
            'content' => '<p>Los <strong>Elementos</strong> son los datos individuales dentro de una sección. Por ejemplo, cada tarjeta de servicio o cada imagen del carrusel es un elemento.</p>
                <h4>Formularios dinámicos:</h4>
                <p>Ya no se usan pares de clave-valor genéricos. Ahora, al seleccionar una <strong>Sección</strong>, el formulario muestra campos específicos según el tipo de sección:</p>
                <ul>
                    <li><strong>Hero con Carrusel</strong> — Elegís entre <em>"Imagen del Carrusel"</em> (subir imagen) o <em>"Estadística"</em> (valor numérico + etiqueta)</li>
                    <li><strong>Tarjetas de Servicio / Características</strong> — Título + Descripción</li>
                    <li><strong>Logos de Clientes</strong> — Nombre del logo + subir logo o elegir uno existente</li>
                    <li><strong>Puntos del Mapa</strong> — Nombre + Latitud + Longitud + Descripción</li>
                    <li><strong>Permisos y Certificaciones</strong> — Tipo (Permiso, Registro, ISO) + Título + Descripción</li>
                    <li><strong>Llamado a la Acción (CTA)</strong> — Texto del botón + URL del botón</li>
                    <li><strong>Misión, Visión y Valores</strong> — Tipo (Misión, Visión, Valor) + Título + Descripción</li>
                    <li><strong>Testimonios</strong> — Texto + Nombre del autor + Cargo del autor</li>
                    <li><strong>Preguntas Frecuentes</strong> — Pregunta + Respuesta</li>
                    <li><strong>Línea de Tiempo</strong> — Año + Título + Descripción</li>
                    <li><strong>Equipo</strong> — Nombre + Cargo + Foto + Biografía</li>
                    <li><strong>Galería</strong> — Subir imagen o elegir existente + Texto alternativo</li>
                </ul>
                <h4>Imágenes:</h4>
                <p>En los campos de imagen, podés elegir entre <strong>"Subir nueva"</strong> o <strong>"Elegir existente"</strong>. Esto aplica tanto para imágenes del hero como para logos y galería.</p>
                <h4>En la tabla:</h4>
                <p>La tabla muestra una columna <strong>"Contenido"</strong> que identifica cada elemento (título, nombre, valor, etc.) para que puedas encontrarlos rápidamente sin abrir cada uno.</p>',
        ],

        'site_settings' => [
            'title' => 'Configuración del Sitio',
            'subtitle' => 'Datos generales, contacto, redes sociales y pie de página',
            'content' => '<p>La <strong>Configuración</strong> contiene datos globales que aparecen en todo el sitio.</p>
                <h4>Grupos disponibles:</h4>
                <p>Cada configuración pertenece a un grupo que se muestra como un <strong>badge de color</strong> en la tabla:</p>
                <ul>
                    <li><strong>General</strong> — Nombre de la empresa, marca</li>
                    <li><strong>Contacto</strong> — Email, teléfono, dirección, horario, WhatsApp</li>
                    <li><strong>Redes Sociales</strong> — Links a Facebook, Instagram, LinkedIn, TikTok, YouTube, etc.</li>
                    <li><strong>Pie de Página</strong> — Descripción del footer, texto de copyright</li>
                </ul>
                <h4>Detalles del formulario:</h4>
                <ul>
                    <li>La <strong>descripción</strong> de cada clave se muestra automáticamente debajo del campo</li>
                    <li>El campo <strong>Tipo</strong> está oculto (siempre es texto)</li>
                </ul>
                <p>💡 <strong>Tip:</strong> Los cambios en configuración se reflejan inmediatamente en el sitio.</p>',
        ],

        'social_media' => [
            'title' => 'Redes Sociales',
            'subtitle' => 'Agregar y configurar redes sociales del sitio',
            'content' => '<p>Las redes sociales se administran desde <strong>Configuración del Sitio</strong> usando el grupo <strong>"Redes Sociales"</strong>.</p>
                <h4>Cómo agregar una red social:</h4>
                <ol>
                    <li>Creá una nueva configuración con grupo <strong>"Redes Sociales"</strong></li>
                    <li><strong>Clave</strong> = nombre de la plataforma en minúsculas (ej: <code>facebook</code>, <code>instagram</code>, <code>tiktok</code>, <code>youtube</code>)</li>
                    <li><strong>Valor</strong> = URL del perfil (ej: <code>https://facebook.com/tupagina</code>). Dejá vacío para ocultar la red social</li>
                    <li><strong>Ícono</strong> (opcional) = Subí un SVG personalizado para plataformas sin ícono integrado</li>
                </ol>
                <h4>Íconos integrados:</h4>
                <p>El sitio tiene íconos integrados para: <strong>Facebook, Instagram, LinkedIn, X/Twitter, YouTube, TikTok, WhatsApp, Telegram y Threads</strong>. Para estas plataformas no necesitás subir un ícono.</p>
                <p>💡 <strong>Tip:</strong> Si una red social no tiene ícono integrado, podés subir un archivo SVG o PNG personalizado.</p>',
        ],

        'navigation' => [
            'title' => 'Navegación',
            'subtitle' => 'Administrar el menú principal del sitio',
            'content' => '<p>Los <strong>Elementos de Navegación</strong> son los links del menú principal del sitio.</p>
                <h4>Campos:</h4>
                <ul>
                    <li><strong>Etiqueta</strong> — El texto que se muestra en el menú</li>
                    <li><strong>URL</strong> — A dónde lleva el link (ejemplo: <code>/nosotros</code>)</li>
                    <li><strong>Destino</strong> — "Misma ventana" o "Nueva ventana"</li>
                    <li><strong>Orden</strong> — Posición en el menú (1 = primero)</li>
                    <li><strong>Activo</strong> — Funciona como toggle de visibilidad: activo = visible, inactivo = oculto</li>
                </ul>
                <p>Los cambios en la navegación se <strong>reflejan inmediatamente</strong> en el sitio. No necesitás hacer ningún paso adicional.</p>',
        ],

        'contact' => [
            'title' => 'Mensajes de Contacto',
            'subtitle' => 'Ver y gestionar los mensajes recibidos',
            'content' => '<p>Todos los mensajes enviados desde el formulario de contacto del sitio aparecen aquí.</p>
                <h4>Acciones disponibles:</h4>
                <ul>
                    <li><strong>Ver</strong> — Leer el mensaje completo</li>
                    <li><strong>Marcar como Leído</strong> — Cambia el estado a "Leído"</li>
                    <li><strong>Marcar como Respondido</strong> — Indica que ya se respondió</li>
                    <li><strong>Exportar CSV</strong> — Descarga todos los mensajes en un archivo Excel/CSV</li>
                </ul>
                <p>💡 <strong>Tip:</strong> Usá los filtros para ver solo mensajes nuevos, leídos o respondidos.</p>',
        ],

        'preview' => [
            'title' => 'Vista Previa',
            'subtitle' => 'Ver el sitio directamente desde el panel',
            'content' => '<p>El CMS ofrece varias formas de previsualizar el sitio:</p>
                <h4>Desde la edición de página:</h4>
                <p>Al editar cualquier página, tenés un botón <strong>"Vista Previa"</strong> que abre la página en una nueva pestaña. No necesitás escribir la URL manualmente.</p>
                <h4>Desde el panel principal:</h4>
                <p>El widget <strong>"Vista Previa del Sitio"</strong> en el dashboard muestra enlaces directos a cada página publicada, incluyendo contenido en borrador si estás logueado.</p>
                <h4>Modo borrador:</h4>
                <ol>
                    <li>Asegurate de estar logueado como administrador</li>
                    <li>El contenido en borrador es visible automáticamente para administradores logueados</li>
                    <li>Los visitantes del sitio solo ven contenido publicado</li>
                </ol>',
        ],

        'language' => [
            'title' => 'Cambiar Idioma',
            'subtitle' => 'Español e inglés disponibles',
            'content' => '<p>El panel de administración está disponible en <strong>Español</strong> e <strong>Inglés</strong>.</p>
                <h4>Cómo cambiar:</h4>
                <ol>
                    <li>Hacé click en tu nombre de usuario (arriba a la derecha)</li>
                    <li>Seleccioná <strong>"English"</strong> o <strong>"Español"</strong></li>
                </ol>
                <p>El idioma se guarda en tu sesión — cada usuario puede usar el que prefiera.</p>',
        ],

        'tips' => [
            'title' => 'Consejos y Buenas Prácticas',
            'subtitle' => 'Lo que debés y no debés hacer',
            'content' => '<h4>✅ Buenas prácticas:</h4>
                <ul>
                    <li>Usá "Borrador" para preparar contenido antes de publicarlo</li>
                    <li>Revisá el sitio después de cada cambio usando el botón de <strong>Vista Previa</strong></li>
                    <li>Exportá los mensajes de contacto periódicamente como respaldo</li>
                    <li>Usá el toggle de <strong>visibilidad</strong> para ocultar secciones temporalmente sin eliminarlas</li>
                    <li>Podés agregar redes sociales desde <strong>Configuración del Sitio &gt; Redes Sociales</strong></li>
                    <li>Subí imágenes para el carrusel del hero desde <strong>Elementos de Sección</strong></li>
                </ul>
                <h4>❌ Evitar:</h4>
                <ul>
                    <li><strong>No elimines páginas principales</strong> (Inicio, Nosotros, Servicios, Contacto) — el sitio dejará de funcionar correctamente</li>
                    <li><strong>No dejes todas las páginas en borrador</strong> — el sitio mostrará errores 404</li>
                    <li><strong>No elimines secciones si no estás seguro</strong> — usá el toggle de visibilidad en su lugar</li>
                </ul>',
        ],
    ],
];
