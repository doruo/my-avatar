<?php

namespace App\EventListener;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;

class MaintenanceEventListener
{
    public function __construct(
        private Environment $twig,
        #[Autowire('%env(bool:MAINTENANCE_MODE)%')]
        private bool $isMaintenance){
    }

    #[AsEventListener(event: KernelEvents::REQUEST, priority: PHP_INT_MAX - 1000)]
    public function onMaintenance(RequestEvent $event){

        if ($this->isMaintenance){
            $event->setResponse(new Response($this->twig->render('maintenance.html.twig'), Response::HTTP_SERVICE_UNAVAILABLE));
            $event->stopPropagation(); // pour que les autres listeners ne soit écoutés
        }

    }

}