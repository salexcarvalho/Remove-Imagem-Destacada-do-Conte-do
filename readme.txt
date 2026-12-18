=== Remove Imagem Destacada do Conteúdo ===
Contributors: salexcarvalho
Tags: featured image, thumbnail, content, duplicate image, posts
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Removes the first occurrence of the featured image from inside the post content to avoid duplicated images.

== Description ==

Many themes already display the featured image at the top of a single post. If the same image is also inserted at the beginning of the content, visitors see it twice. This plugin removes the first `<img>` in the post content that uses the featured image file.

**How it works**

* Runs only on single posts (post type `post`), inside the main loop and main query.
* Finds the featured image file name and removes the first matching `<img>` tag from the content.
* Does not change the stored post content, only what is displayed.
* No settings: activate and it works.

*Nota (PT-BR):* o plugin não possui textos de interface; a descrição completa em português está no README do repositório.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP through **Plugins > Add New**.
2. Activate the plugin through the **Plugins** menu.

== Frequently Asked Questions ==

= Does it change my posts in the database? =

No. The image is only removed from the displayed content.

= Does it work on pages or custom post types? =

No. Only on single posts (`post`).

= Does it remove every copy of the image? =

No, only the first occurrence.

== Changelog ==

= 1.0 =
* Initial release.
* The image matching now uses a linear pattern (no regex backtracking) and a prefixed function name.

== Upgrade Notice ==

= 1.0 =
Initial release.
