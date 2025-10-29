<?php

namespace Espo\Modules\AutoCRM\Controllers;

use Espo\Modules\Crm\Controllers\Lead as CrmLead;
use Espo\Core\Api\Request;
use Espo\Core\Exceptions\BadRequest;
use Espo\Core\Exceptions\Forbidden;
use Espo\Core\Exceptions\NotFound;
use stdClass;

class Lead extends CrmLead
{
    /**
     * Find contacts with the same email address as the lead.
     *
     * @throws BadRequest
     * @throws Forbidden
     * @throws NotFound
     */
    public function postActionFindContacts(Request $request, \Espo\Core\Api\Response $response): stdClass
    {
        $leadId = $request->getRouteParam('id');
        
        if (!$leadId) {
            throw new BadRequest('No Lead ID provided.');
        }
        
        $readParams = \Espo\Core\Record\ReadParams::create();
        $lead = $this->getRecordService()->read($leadId, $readParams);

        $emailAddress = $lead->get('emailAddress');
        
        if (!$emailAddress) {
            return (object) [
                'success' => false,
                'message' => 'Lead has no email address',
                'contacts' => []
            ];
        }

        // Find contacts with the same email address
        // Get EntityManager from parent
        $entityManager = $this->entityManager;
        
        // Find email address entity first
        $emailAddressEntity = $entityManager->getRepository('EmailAddress')
            ->where(['lower' => strtolower($emailAddress)])
            ->findOne();
        
        if (!$emailAddressEntity) {
            return (object) [
                'success' => true,
                'email' => $emailAddress,
                'contacts' => [],
                'count' => 0
            ];
        }
        
        // Find contacts linked to this email address
        $collection = $entityManager
            ->getRDBRepository('Contact')
            ->distinct()
            ->join('emailAddresses')
            ->where(['emailAddresses.id' => $emailAddressEntity->getId()])
            ->find();
        
        $contacts = [];
        foreach ($collection as $contact) {
            $contacts[] = (object) [
                'id' => $contact->getId(),
                'name' => $contact->getName()
            ];
        }
        
        return (object) [
            'success' => true,
            'email' => $emailAddress,
            'contacts' => $contacts,
            'count' => count($contacts)
        ];
    }
}

