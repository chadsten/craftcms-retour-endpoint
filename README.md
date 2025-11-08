# Retour Endpoint Plugin for Craft CMS

A production-ready Craft CMS plugin that provides a public CSV endpoint for exporting Retour redirect data.

## Requirements

- Craft CMS 5.0 or later
- Retour plugin 5.0 or later
- PHP 8.2 or later

## Configuration

### Available Fields

These are fields directly available from Retour's CSV export.

- `redirectSrcUrl` - Legacy URL Pattern (the URL being redirected from)
- `redirectDestUrl` - Redirect To (the URL being redirected to)
- `redirectMatchType` - Match Type (exactmatch or regexmatch)
- `redirectHttpCode` - HTTP Status (301, 302, etc.)
- `siteId` - Site ID (null = all sites)
- `redirectSrcMatch` - Legacy URL Match Type
- `hitCount` - Hits (number of times this redirect has been triggered)
- `associatedElementId` - Short Link Element ID
- `hitLastTime` - Last Hit (timestamp of when the redirect was last hit)
- `priority` - Priority (redirect priority)

**Default Fields**: `redirectSrcUrl`, `redirectDestUrl`, `redirectHttpCode`

## Usage

### CSV Export Endpoint

Access the CSV export at:

```
https://your-site.com/actions/retour-endpoint/export/csv
```

This endpoint:
- Requires no authentication (public endpoint)
- Returns CSV file with configured fields
- Includes proper HTTP headers for file download

### Example Response

```csv
Source URL,Target URL,HTTP Code
/old-page,/new-page,301
/legacy-url,/current-url,301
```

## Support

- GitHub Issues: https://github.com/chadsten/craftcms-retour-endpoint/issues

## License

MIT License - see LICENSE file for details

## Credits

Developed by Chadsten

Built for Craft CMS and Retour by nystudio107
