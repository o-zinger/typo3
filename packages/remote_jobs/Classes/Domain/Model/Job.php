<?php
namespace Blueways\RemoteJobs\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class Job extends AbstractEntity
{
    protected string $title = '';
    protected string $contact = '';
    protected string $contactPhone = '';
    protected string $metaDescription = '';
    protected string $metaKeywords = '';
    protected string $description = '';

    protected string $publicationLink = '';

    public function getPublicationLink(): string
    {
        return $this->publicationLink;
    }

    public function setPublicationLink(string $publicationLink): void
    {
        $this->publicationLink = $publicationLink;
    }


    protected ?Job $l10nParent = null;

    public function getL10nParent(): ?Job
    {
        return $this->l10nParent;
    }

    public function setL10nParent(?Job $parent): void
    {
        $this->l10nParent = $parent;
    }

    /**
     * @var int
     */
    protected int $applicationDeadline = 0;

    public function getApplicationDeadline(): int
    {
        return $this->applicationDeadline;
    }

    public function setApplicationDeadline(int $timestamp): void
    {
        $this->applicationDeadline = $timestamp;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getContact(): string
    {
        return $this->contact;
    }

    public function setContact(string $contact): void
    {
        $this->contact = $contact;
    }

    public function getContactPhone(): string
    {
        return $this->contactPhone;
    }

    public function setContactPhone(string $contactPhone): void
    {
        $this->contactPhone = $contactPhone;
    }

    public function getMetaDescription(): string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(string $metaDescription): void
    {
        $this->metaDescription = $metaDescription;
    }

    public function getMetaKeywords(): string
    {
        return $this->metaKeywords;
    }

    public function setMetaKeywords(string $metaKeywords): void
    {
        $this->metaKeywords = $metaKeywords;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}