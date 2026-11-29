<?php
/**
 * Title: Person page
 * Slug: wir-mittendrin/hidden-person-single
 * Keywords: person
 * Description: Detail page of a person.
 * Viewport Width: 1280
 * Inserter: no
 *
 * Teil eines Modul-Templates (Phase 6a). Erzeugt mit tools/patterns (Phase 6a).
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"wm-entry-columns"} -->
<div class="wp-block-columns alignwide wm-entry-columns"><!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:post-featured-image {"aspectRatio":"1","className":"wm-person-photo"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"70%"} -->
<div class="wp-block-column" style="flex-basis:70%"><!-- wp:post-title {"level":1} /-->

<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /-->

<!-- wp:post-content {"layout":{"type":"constrained","justifyContent":"left"}} /-->

<!-- wp:wir-mittendrin/details {"fields":["groups","email","phone"]} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
