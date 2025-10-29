<?php

namespace Espo\Modules\AutoCRM;

use Espo\Core\Binding\Binder;
use Espo\Core\Binding\BindingProcessor;

class Binding implements BindingProcessor
{
    public function process(Binder $binder): void
    {
        // Bind the custom Lead controller to override the CRM Lead controller
        $binder->bindImplementation(
            'Espo\\Modules\\Crm\\Controllers\\Lead',
            'Espo\\Modules\\AutoCRM\\Controllers\\Lead'
        );
    }
}

