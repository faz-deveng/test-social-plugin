=== Social Content Importer ===
Contributors: nowfinance
Tags: tiktok, instagram, linkedin, social media, content import
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Imports TikTok, Instagram, and LinkedIn posts into social-videos with thumbnails, stats, tags, and video_format terms.

== Description ==

WordPress plugin for importing TikTok, Instagram, and LinkedIn content into `post_type=social-videos`.

The plugin entry point is `social-content-importer.php`. Shared bootstrap logic lives in `includes/bootstrap.php`.

## Structure

```text
social-content-importer/
  social-content-importer.php
  admin/
    class-sci-admin.php
  includes/
    bootstrap.php
    class-sci-cli.php
    class-sci-helpers.php
    class-sci-importer.php
    class-sci-instagram-api.php
    class-sci-linkedin-api.php
    class-sci-plugin.php
    class-sci-post-type.php
    class-sci-rest-api.php
    class-sci-settings.php
    class-sci-tiktok-api.php
  assets/
    admin/admin.css
```

## Admin Pages

The plugin adds a top-level **Social Content** menu in WordPress with:

- Dashboard
- TikTok API
- Instagram API
- LinkedIn API
- Import Tools
- History
- Settings
- Help

## ACF Field Mapping

Imported posts are created or updated in `post_type=social-videos` and mapped to:

- `video_url`
- `image_url`
- `_thumbnail_id` / featured image
- `like_count`
- `comment_count`
- `post_unique_id`
- `hashtags`
- `button_link`
- `video_description`
- `post_date`
- `short_description`

The importer also attaches the `Images` or `Video` term in the `video_format` taxonomy to each imported `social-videos` post based on the media type. Instagram and LinkedIn image imports populate `image_url`; video imports continue to populate `video_url`. The `post_unique_id` field stores the platform-specific item ID for safer future updates.

For video posts, the importer downloads the platform thumbnail into the WordPress media library and sets it as the post featured image. TikTok uses `cover_image_url`; Instagram uses `thumbnail_url` where available; LinkedIn uses the Videos API `thumbnail` value where available. Existing manually selected featured images are preserved.

Each imported post is also assigned a standard WordPress tag for its source: `TikTok`, `Instagram`, or `LinkedIn`. LinkedIn imports are also assigned the standard WordPress `LinkedIn` category. The public REST response includes source terms in the `tags` array, format terms in the `video_format` array, and standard WordPress categories in `wp_categories` / `source_categories`.

The importer first matches existing posts by private source tracking meta keys such as `_NSCI_source`, `_NSCI_source_id`, and `_NSCI_source_key`. If no source match exists, it checks `post_unique_id` for the same source before falling back to an exact post heading match in `post_type=social-videos` only when the matched post has no saved `_NSCI_source_key`, so older imports can be updated without overwriting unrelated source-tracked posts.

Import runs are recorded in Social Content > History with run time, requested source, API item counts, created/updated/skipped totals, duration, and recent errors.

Use **Update Existing** from Social Content > Import Tools when you only want to refresh posts that already exist. Update-only runs fetch the latest API items, update matched posts, and skip new/unmatched platform items without creating new WordPress posts.

## TikTok Setup

1. Create a TikTok developer app.
2. Enable Login Kit for Web and Display API.
3. Request `video.list` for imports and `user.info.basic` for basic profile checks.
4. In WordPress, go to Social Content > TikTok API.
5. Copy the redirect URI into the TikTok app Login Kit web configuration. The URI is a static REST callback path because TikTok does not allow query parameters in registered redirect URIs.
6. Enter the Client Key and Client Secret, save, then connect the account.

## Instagram Setup

Use a professional Instagram account and Meta API access.

The plugin supports both Graph hosts:

- `graph.facebook.com` for Instagram API with Facebook Login.
- `graph.instagram.com` for Instagram API with Instagram Login.

In WordPress, go to Social Content > Instagram API and enter the Instagram User ID, access token, Graph host, and API version.

## LinkedIn Setup

Use a LinkedIn app with Community Management API access.

In WordPress, go to Social Content > LinkedIn API and enter:

- LinkedIn access token.
- Author URN, such as `urn:li:organization:123456` for a company page or `urn:li:person:abc123` for member posts.
- LinkedIn API version in `YYYYMM` format, for example `202605`.
- Number of posts to fetch and cache duration.

The importer reads posts from the versioned `https://api.linkedin.com/rest/posts` endpoint using the author finder. It also checks `https://api.linkedin.com/rest/socialActions/{postUrn}` for like and comment counts. LinkedIn image and video asset URLs are resolved through the Images and Videos APIs when a post references media.

## API Scopes

TikTok:

- `video.list` - required to read the connected user's public videos for imports.
- `user.info.basic` - used only for basic profile/user checks.

Instagram:

- `graph.facebook.com` / Facebook Login flow: `instagram_basic`, `pages_show_list`, and `pages_read_engagement`.
- `graph.instagram.com` / Instagram Login flow: `instagram_business_basic`.

LinkedIn:

- Organization/company page posts: `r_organization_social` for Posts API reads, plus `r_organization_social_feed` for social-action/comment/reaction reads where LinkedIn requires Community Management feed access.
- Member posts: `r_member_social` for Posts API reads, plus `r_member_social_feed` for social-action/comment/reaction reads. LinkedIn treats member read access as restricted.

The plugin does not publish content, manage comments, send messages, or read Instagram insights, so it does not require publishing, messaging, comment-management, or insights scopes.

## Importing

Use Social Content > Import Tools, or run:

```bash
wp social-content import
```

Other WP-CLI helpers:

```bash
wp social-content status
wp social-content import tiktok
wp social-content import instagram
wp social-content import linkedin
wp social-content import --update-only
wp social-content import all --update-only
wp social-content update
wp social-content update tiktok
wp social-content update instagram
wp social-content update linkedin
wp social-content list
```

## REST Endpoint

```text
/wp-json/social-content/v1/posts
```

Public access is enabled by default for existing frontend integrations. It can be disabled from Social Content > Settings, which limits the endpoint to administrators.

Optional query params:

```text
?count=10&source=tiktok
?count=10&source=instagram
?count=10&source=linkedin
```

The admin-only import endpoint also accepts `mode=update` to update matched posts without creating new posts:

```text
POST /wp-json/social-content/v1/import
source=all&mode=update
```
