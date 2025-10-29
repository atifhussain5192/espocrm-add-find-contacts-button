define('autocrm:handlers/lead/find-contacts', ['action-handler'], function (ActionHandler) {
    
    class FindContactsHandler extends ActionHandler {
        
        findContacts() {
            var model = this.view.model;
            
            if (!model.id) {
                Espo.Ui.notify(this.view.translate('Record not saved', 'messages'));
                return;
            }

            var leadEmail = model.get('emailAddress');
            
            if (!leadEmail) {
                Espo.Ui.notify(this.view.translate('No Email Address', 'labels', 'AutoCRM'), 'warning');
                return;
            }

            Espo.Ui.notify(this.view.translate('Loading', 'labels', 'AutoCRM'));
            
            // Call the API to find contacts
            Espo.Ajax.postRequest('Lead/' + model.id + '/action/findContacts')
                .then(response => {
                    Espo.Ui.notify(false);
                    
                    if (response.success && response.contacts && response.contacts.length > 0) {
                        var contactNames = response.contacts.map(function(contact) {
                            return contact.name;
                        }).join('<br>');
                        
                        var message = 'Found ' + response.count + ' contact' + (response.count !== 1 ? 's' : '') + 
                            ' with email: ' + response.email + '<br><br>' + contactNames;
                        
                        Espo.Ui.dialog({
                            body: message,
                            buttonList: [
                                {
                                    name: 'close',
                                    text: 'Close',
                                    onClick: function (dialog) {
                                        dialog.close();
                                    }
                                }
                            ]
                        }).show();
                    } else {
                        Espo.Ui.dialog({
                            body: this.view.translate('No Contacts Found', 'labels', 'AutoCRM'),
                            buttonList: [
                                {
                                    name: 'close',
                                    text: 'Close',
                                    onClick: function (dialog) {
                                        dialog.close();
                                    }
                                }
                            ]
                        }).show();
                    }
                })
                .catch(error => {
                    Espo.Ui.notify(false);
                    var errorMsg = error.message || 'Failed to fetch contacts';
                    if (error.responseText) {
                        try {
                            var parsed = JSON.parse(error.responseText);
                            errorMsg = parsed.message || errorMsg;
                        } catch (e) {}
                    }
                    Espo.Ui.error(errorMsg);
                });
        }
    }

    return FindContactsHandler;
});

