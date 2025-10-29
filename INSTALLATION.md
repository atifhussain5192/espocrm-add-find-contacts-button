# Installation and Setup Instructions

## What This Module Does

This custom module adds a "Find Contacts" button to the Leads action dropdown menu. When clicked, it:
1. Retrieves the email address from the current Lead
2. Searches for all Contact records with the same email address
3. Displays the list of matching contacts in an alert dialog

## Installation Steps

### 1. Files Already Created

The module files are already in place at:
```
custom/Espo/Modules/AutoCRM/
```

### 2. Rebuild EspoCRM

Run the rebuild command to compile and load the module:

```bash
cd /var/www/html/EspoCRM
php rebuild.php
```

This will:
- Compile the JavaScript files
- Load the module metadata
- Register the routes and controllers

### 3. Clear Browser Cache

After rebuilding, clear your browser cache or do a hard refresh (Ctrl+F5) to load the new JavaScript files.

### 4. Verify Installation

1. Log into EspoCRM
2. Navigate to a Lead record
3. Check the action dropdown menu (three dots icon)
4. You should see the "Find Contacts" option

## Usage

1. Open any Lead record
2. Look for the action dropdown (three dots icon in the top right)
3. Click on "Find Contacts"
4. The system will:
   - Show a loading notification
   - Search for contacts with matching email addresses
   - Display results in an alert dialog

## Troubleshooting

### Button Doesn't Appear

1. Run `php rebuild.php` again
2. Clear browser cache
3. Check browser console for JavaScript errors (F12)

### No Results Found

1. Ensure the Lead has an email address
2. Ensure there are Contacts with the same email address
3. Check server logs in `data/logs/` for errors

### API Errors

1. Check server logs: `tail -f data/logs/espo-*.log`
2. Verify PHP syntax: `php -l custom/Espo/Modules/AutoCRM/Controllers/Lead.php`
3. Ensure you have permission to read Contact records

### Files to Check

Key files in the module:
- `Controllers/Lead.php` - Backend controller with findContacts logic
- `Resources/client/custom/src/views/lead/record/detail.js` - Frontend view extension
- `Resources/metadata/clientDefs/Lead.json` - Metadata configuration
- `Resources/i18n/en_US/*.json` - Translations

## Customization

### Change Button Label

Edit: `Resources/i18n/en_US/Lead.json`
```json
{
    "labels": {
        "Find Contacts": "Your Custom Label"
    }
}
```

### Modify Search Logic

Edit: `Controllers/Lead.php` - The `postActionFindContacts` method

### Change Alert Message

Edit: `Resources/client/custom/src/views/lead/record/detail.js` - The alert display logic

## Technical Details

### API Endpoint
```
POST /api/v1/Lead/{id}/action/findContacts
```

### Response Format
```json
{
    "success": true,
    "email": "example@domain.com",
    "contacts": [
        {
            "id": "contact-id",
            "name": "Contact Name"
        }
    ],
    "count": 1
}
```

### How Email Matching Works

1. The module retrieves the Lead's email address
2. Queries the EmailAddress repository to find the email ID
3. Searches for Contacts linked to that email address ID
4. Returns matching contacts with their names

## Support

For issues or questions:
1. Check EspoCRM logs: `data/logs/`
2. Enable debug mode in `data/config.php`
3. Review the README.md file for detailed documentation

