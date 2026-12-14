<?php
namespace Blueways\RemoteJobs\Controller;

use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use Blueways\RemoteJobs\Domain\Repository\JobRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;

class JobController extends ActionController
{
    protected JobRepository $jobRepository;

    public function __construct(JobRepository $jobRepository)
    {
        $this->jobRepository = $jobRepository;
    }

    public function listAction(): ResponseInterface

    {
        // Storage PID
        $querySettings = $this->jobRepository->createQuery()->getQuerySettings();
       // TEST querySettings->setStoragePageIds([123,2379]);
        $this->jobRepository->setDefaultQuerySettings($querySettings);

        $jobs = $this->jobRepository->findAll();

        $this->view->assign('jobs', $jobs);
      //  \TYPO3\CMS\Extbase\Utility\DebuggerUtility::var_dump($jobs);
        return $this->htmlResponse();
    }

    /**
     * Action to display details of a single vacancy
     *
     * @param int $job UID вакансии
     * @return ResponseInterface
     */
    public function detailAction(int $job = 0): ResponseInterface
    {
        if ($job === 0) {
            $this->addFlashMessage(
                'Job not found',
                'Error',
                //\TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR
                ContextualFeedbackSeverity::ERROR  // TYPO3 v13
            );
            return $this->redirect('list');
        }

        $jobObject = $this->jobRepository->findByUid($job);

        if ($jobObject === null) {
            $this->addFlashMessage(
                'Job not found',
                'Error',
                \TYPO3\CMS\Core\Messaging\AbstractMessage::ERROR
            );
            return $this->redirect('list');
        }

        $this->view->assign('job', $jobObject);
        return $this->htmlResponse();
    }
}
