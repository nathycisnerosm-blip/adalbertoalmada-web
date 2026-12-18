# Adalberto Almada – Abogado (tema de WordPress)

Tema de WordPress hecho a medida para el sitio de Adalberto Almada, abogado laboralista y de la salud en la Ciudad de Buenos Aires.

**Sitio en vivo:** [adalbertoalmada.online](https://adalbertoalmada.online)

![Vista del tema](screenshot.png)

## Qué incluye

- **Páginas propias:** inicio, áreas de práctica (con una página por cada área), sobre mí, contacto y 404.
- **Blog nativo** con listado, artículos y categorías.
- **Configuración automática:** al activar el tema se crean las páginas, las categorías y tres artículos de ejemplo, y quedan listas la portada y el blog.
- **Contacto directo** por WhatsApp y correo, con llamados a la acción en cada página.
- **SEO:** títulos, descripciones y datos estructurados de la organización, compatibles con el plugin AIOSEO.
- **Preparado para agentes de IA:** versión en Markdown de cada página, un servidor MCP de solo lectura y señales de contenido en robots.txt.
- **Diseño responsive** con identidad propia: logo, monograma, ilustraciones en SVG y favicons.

## Tecnologías

- WordPress (tema clásico en PHP, sin constructor visual)
- PHP 7.4 o superior, WordPress 6.3 o superior
- HTML, CSS y JavaScript sin frameworks
- Alojado en Hostinger

## Estructura

```
├── functions.php        Carga del tema, estilos y scripts
├── front-page.php       Portada
├── page-*.php           Áreas, sobre mí y contacto
├── home.php, single.php, archive.php   Blog
├── inc/
│   ├── setup.php        Configuración inicial al activar el tema
│   ├── areas.php        Contenido de las áreas de práctica
│   ├── seo.php          SEO y datos estructurados
│   ├── agent.php        Markdown y servidor MCP para agentes de IA
│   └── helpers.php      Funciones de apoyo
└── assets/              CSS, JavaScript, imágenes y logos
```

## Instalación

1. Copiá la carpeta del tema en `wp-content/themes/`.
2. Activalo desde **Apariencia → Temas**.
3. El tema crea las páginas y el contenido de ejemplo por su cuenta.

## Autoría

Diseño y desarrollo: **Nathaly Cisneros**, desarrollo de sitios web para emprendedores y profesionales.

El contenido, los textos, el nombre y el logo pertenecen a Adalberto Almada.

## Licencia

El código del tema se publica bajo GNU General Public License v2 o posterior, como indica `style.css`.
