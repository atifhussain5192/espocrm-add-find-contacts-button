# AutoCRM - Find Contacts Feature

This module adds a "Find Contacts" button to the Leads action dropdown menu. When clicked, it searches for all contacts with the same email address as the lead and displays them in an alert.

## Features

- Adds a "Find Contacts" action to the Leads dropdown menu
- Searches for contacts with matching email addresses
- Displays results in an alert dialog
- Handles cases where lead has no email or no contacts are found

## Files Structure

```
custom/Espo/Modules/AutoCRM/
├── Binding.php                                    # Module binding configuration
├── Controllers/
│   └── Lead.php                                  # Controller with findContacts action
├── Resources/
│   ├── client/
│   │   └── custom/
│   │       └── src/
│   │           ├── controllers/
│   │           │   └── lead.js                    # Client-side controller
│   │           └── views/
│   │               └── lead/
│   │                   └── record/
│   │                       └── detail.js         # Detail view with action button
│   ├── i18n/
│   │   └── en_US/
│   │       ├── Lead.json                         # Translations for Lead
│   │       └── AutoCRM.json                # Module translations
│   ├── metadata/
│   │   └── clientDefs/
│   │       └── Lead.json                         # Client metadata extension
│   └── module.json                               # Module configuration
└── README.md                                      # This file
```

## Installation

1. The module files are already in place at `custom/Espo/Modules/AutoCRM/`
2. Rebuild EspoCRM by running: `php rebuild.php`
3. Clear browser cache

## Usage

1. Navigate to any Lead record
2. Click on the action dropdown (three dots menu)
3. Click "Find Contacts"
4. The system will search for contacts with the same email address and display them in an alert

## How It Works

### Backend (PHP)
- The `Lead` controller extends the CRM Lead controller
- Implements `postActionFindContacts()` method
- Searches for contacts by matching email addresses using the EmailAddress repository
- Returns a JSON response with contact details

### Frontend (JavaScript)
- Extends the Lead detail view to add the menu action
- Calls the backend API when the button is clicked
- Displays results in an alert dialog
- Handles loading states and errors

## API Endpoint

```
POST /api/v1/Lead/{id}/action/findContacts
```

Response format:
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

## Customization

To modify the button label, edit:
- `custom/Espo/Modules/AutoCRM/Resources/i18n/en_US/Lead.json`
- `custom/Espo/Modules/AutoCRM/Resources/i18n/en_US/AutoCRM.json`

To modify the search logic, edit:
- `custom/Espo/Modules/AutoCRM/Controllers/Lead.php`

## Troubleshooting

1. If the button doesn't appear, run `php rebuild.php`
2. If search doesn't work, check EspoCRM logs in `data/logs/`
3. Ensure you have permissions to read Lead and Contact records

