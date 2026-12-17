# Legacy single-view behaviour (cb-global42026), for rebuilding the new templates

Source: `/var/www/global4/wp-content/themes/cb-global42026`.

## Template routing

- `post` (news): `single.php`.
- `case_study` (rewrite slug `customers`), `webinar` (slug `webinars`) and any other CPT with no `single-{type}.php`: **`page.php`**. Done by `cb_global42026_use_page_template_for_cpts()` in `inc/posttypes.php` (filter `template_include`: if the resolved template is `single.php` and it is not a `post`, use `get_query_template('page')`). `page.php` is just `<main id="main">` + `the_content()` in a loop, nothing else.
- `download` (slug `download`): `single-download.php`, but normally never seen. `cb_global42026_download_redirect()` (`inc/downloads.php`, `template_redirect`) reads ACF `file` (array, `url`) and 302-redirects to the file with `X-Robots-Tag: noindex`. The template only renders when no file is set: `.cb-single__intro` with h1 title, breadcrumbs, and the text "No file is currently available for this download." The CPT supports only `title`. Also noindex + sitemap-excluded in that file, and `?wpdmdl=ID` legacy links redirect via `cb_legacy_downloads()` (ID -> slug map). Fields: one ACF field `file` (group_cb_downloads).
- `page`: `page.php` (same as above, blocks only).
- `index.php` is a bare fallback (container, article, h1, the_content).

## Case study single view

There is no case-study template. A case_study post is a block-built page rendered through `page.php`, with no title/date/thumbnail printed by the template. Real content (20 published) is always: `cb-hero` (hero_title is the page h1, hero_content = summary text), several `cb-text-image`, `cb-text-testimonial`, occasionally `cb-spacer` / `cb-tabbed-content`. The hero block prints breadcrumbs itself (`cb_render_breadcrumbs()` below the hero, skipped on the front page and /contact).

Breadcrumbs for case_study: Home / (page whose path equals the CPT rewrite slug `customers`, if it exists) / current title. For `post`: Home / News page (`get_page_by_path('news')`) / title. For pages: Home / ancestors / title. Not rendered on `landing_page`. Markup `nav.cb-breadcrumbs[aria-label=Breadcrumb]` with `/` separators and `aria-current="page"` on the last item.

Case study CPT fields: supports title, editor, thumbnail, revisions. One ACF field: `card_description` (textarea, used by the old grid card). Taxonomies `industry` and `solution` (both hierarchical). Used only by the listing cards (the old card showed Industry:/Solution: term lines, description, "View case study"). No logo or hero-image meta exists; the new `feed` block's case-study tile reads an optional `logo` meta (attachment ID) and uses the featured image as the tile photo.

## Post single view (`single.php`)

Structure, top to bottom:
1. `.cb-single__intro` (navy band, fixed-header clearance padding): `<h1>` post title; meta row: `get_the_date()` and `{n} min read` (`estimate_reading_time_in_minutes( get_the_content() )`, 300 wpm, in `inc/utilities.php`).
2. `.container` with `cb_render_breadcrumbs()`.
3. `.container > .row`: main column `col-12 col-lg-9`, sidebar `col-12 col-lg-3` (sidebar only when the post has a category).
4. Main: featured image (if `has_post_thumbnail`, size `large`, 21/9 crop, radius); `<article class="post_class cb-single__content">` with `the_content()`; prev/next nav (`get_previous_post()` / `get_next_post()`, no same-category restriction; "<- Previous" / "Next ->" label + title; empty `<span>` when no previous) with `aria-label="Post navigation"`.
5. Sidebar "Related posts": WP_Query post, 5 posts, `post__not_in` current, `category__in` = the FIRST category only, `ignore_sticky_posts`; each item thumbnail (`thumbnail` size), title, date.

Content filters affecting posts (`inc/post-index.php`): `cb_strip_duplicate_title_heading` (the_content priority 20, only `is_singular('post')`) removes a leading h1 always, or a leading h2 whose text equals the title, because single.php already prints the h1. `cb_redirect_category_archives()` 301s category archives to `/news/?filter={slug}` (no category/tag/author archives or search templates exist). Post content in the DB is classic core blocks (paragraph, heading, list, image, media-text, table, quote, group); no ACF blocks in posts except legacy `cb-related-posts` on one post.

CSS: `src/css/single.css` (`.cb-single__*`, uses `--col-navy-900`, to be re-expressed with semantic tokens). Layout at >=992px is 9/3 columns; below that the sidebar stacks.

## Suggested rebuild

- `single.php`: dark intro band (h1, date, reading time), breadcrumbs, article with featured image, prev/next, and a "You might also like" row. The comps (B32) want a 3-card row with a "View all news" link: that is exactly the `feed` block with `source=related_posts` (excludes the current post, optional categories, count 3), so the template can call `render_block( ... )` / `do_blocks()` with that block rather than a custom sidebar query.
- Keep the `template_include` rule so case_study and webinar singles use the page template (blocks only), or add `single-case_study.php` if the comps need a hero from the featured image.
- Keep `single-download.php` + the redirect behaviour unchanged.
