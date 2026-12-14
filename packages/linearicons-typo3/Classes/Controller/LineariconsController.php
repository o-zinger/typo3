<?php
namespace KSU\LinearIconsTypo3\Controller;

use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use Psr\Http\Message\ResponseInterface;



class LineariconsController extends ActionController
{
    public function defaultAction(): ResponseInterface
    {
        return $this->htmlResponse();
    }
}