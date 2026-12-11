# JoomGalleryPlugin

Content plugin for [JoomGallery](https://www.joomgalleryfriends.net/) 4 (Joomla 5 and 6). It replaces tags in articles and other content with a single image or a gallery of a category.

This plugin is a reimplementation of [JoomPlu](https://github.com/JoomGalleryfriends/JoomPlu) for Joomla 4 and later. It is based on [mastervanleeuwen/JoomGalleryPlugin](https://github.com/mastervanleeuwen/JoomGalleryPlugin).

## Usage

```
{joomgallery:1 type=thumbnail}
{joomgallerycat:1 limit=12}
```

The first tag shows one image, the second a gallery of a category. The number after the colon is the id of the image or the category.

Options are written after the id. Separate them with spaces or with the pipe symbol `|`; both work and can be mixed:

```
{joomgallery:1 type=thumbnail align=right}
{joomgallery:1 type=thumbnail|align=right|caption}
```

### Image options

| Option | Values | Description |
|---|---|---|
| `type` | `thumbnail`, `detail`, `original` | Image size. `thumb`, `orig`, `img` and `image` are accepted too (`image` and `img` mean the detail size, which is what the JoomBu button inserts). Default: `detail`. |
| `align` | `left`, `right`, `center` | Alignment of the image. |
| `float` | `0`, `1` | With `1` (default) the text flows around the image (only with `left` and `right`). |
| `linked` | `0`, `1` | With `1` (default) the image links to the JoomGallery image page. `nolink` does the same as `linked=0`. |
| `caption` | no value | Shows the title of the image below it. |

### Category options

| Option | Description |
|---|---|
| `columns` | Number of columns. |
| `top` | Only use the first X images of the sorted list. |
| `shuffle` | `1` shuffles the images that are left after `top`. |
| `limit` | Number of images to show (Y). Applied last. |
| `sort` | Order of the images: `ordering` (order in JoomGallery), `title` (natural, so img2 comes before img10), `date` (image date), `created`, `id`, `hits`, `downloads` or `random`. Without `sort` the order of JoomGallery is kept. |
| `dir` | `asc` (default) or `desc`. Use with `sort`. |

The order is: `sort` and `dir`, then `top`, then `shuffle`, then `limit`.

Examples:

- `{joomgallerycat:3 sort=date dir=desc limit=6}` shows the six newest images.
- `{joomgallerycat:3 sort=hits dir=desc top=20 shuffle=1 limit=6}` shows six random images from the 20 most viewed.

The defaults come from the JoomGallery settings of the category.

### Old JoomPlu tags

Enable "Accept legacy tags" in the plugin parameters to also replace the tags of the old plugin (`{joomplu:1}`, `{joomplucat:1}` and `joomplulink:` links). This only works when the image and category ids are the same as in JoomGallery 3.

## Development

```
node --test tests/js     # tests of the release script
node tools/release.js build   # builds dist/plg_content_joomgallery_<version>.zip
```

See `Changelog.md` for the changes. PHP checks run in GitHub Actions (`.github/workflows/tests.yml`).

## License

GNU General Public License version 3 or later.
