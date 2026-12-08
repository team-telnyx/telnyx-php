<?php

declare(strict_types=1);

namespace Telnyx\PortingOrders\AdditionalDocuments;

use Telnyx\Core\Attributes\Optional;
use Telnyx\Core\Concerns\SdkModel;
use Telnyx\Core\Contracts\BaseModel;
use Telnyx\Core\Omitted;
use Telnyx\PortingOrders\AdditionalDocuments\PortingAdditionalDocument\DocumentType;
use Telnyx\PortingOrders\AdditionalDocuments\PortingAdditionalDocument\RejectReason;
use Telnyx\PortingOrders\AdditionalDocuments\PortingAdditionalDocument\ValidationStatus;

/**
 * @phpstan-type PortingAdditionalDocumentShape = array{
 *   id?: string|null,
 *   contentType?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   documentID?: string|null,
 *   documentType?: null|DocumentType|value-of<DocumentType>,
 *   filename?: string|null,
 *   portingOrderID?: string|null,
 *   recordType?: string|null,
 *   rejectDetails?: string|null,
 *   rejectReason?: null|RejectReason|value-of<RejectReason>,
 *   updatedAt?: \DateTimeInterface|null,
 *   validationStatus?: null|ValidationStatus|value-of<ValidationStatus>,
 * }
 */
final class PortingAdditionalDocument implements BaseModel
{
    /** @use SdkModel<PortingAdditionalDocumentShape> */
    use SdkModel;

    /**
     * Uniquely identifies this additional document.
     */
    #[Optional]
    public ?string $id;

    /**
     * The content type of the related document.
     */
    #[Optional('content_type')]
    public ?string $contentType;

    /**
     * ISO 8601 formatted date indicating when the resource was created.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * Identifies the associated document.
     */
    #[Optional('document_id')]
    public ?string $documentID;

    /**
     * Identifies the type of additional document.
     *
     * @var value-of<DocumentType>|null $documentType
     */
    #[Optional('document_type', enum: DocumentType::class)]
    public ?string $documentType;

    /**
     * The filename of the related document.
     */
    #[Optional]
    public ?string $filename;

    /**
     * Identifies the associated porting order.
     */
    #[Optional('porting_order_id')]
    public ?string $portingOrderID;

    /**
     * Identifies the type of the resource.
     */
    #[Optional('record_type')]
    public ?string $recordType;

    /**
     * Human-readable detail matching reject_reason; null unless validation_status is rejected.
     */
    #[Optional('reject_details', nullable: true)]
    public ?string $rejectDetails;

    /**
     * Structured reason the document was rejected; null unless validation_status is rejected. other is used only for documents too large for automated processing (upload a smaller file or contact support).
     *
     * @var value-of<RejectReason>|null $rejectReason
     */
    #[Optional('reject_reason', enum: RejectReason::class, nullable: true)]
    public ?string $rejectReason;

    /**
     * ISO 8601 formatted date indicating when the resource was updated.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

    /**
     * Document validation outcome. pending: the document passed sync checks and awaits a possible async AI verdict, or sync validation failed open on a newly inserted row (transient download error or unexpected exception — sync checks not known to have passed). An async verdict is possible only when the porting order is not in draft status, the document_validation_worker feature flag is enabled, the document type is invoice or csr, the row is not a re-upload conflict, and enqueue succeeded — otherwise the row keeps its sync verdict (pending stays pending; rejected stays rejected). Sync validation produces only pending or rejected; validated and validated_with_warnings are produced exclusively by the async validator. rejected is the document's most recent validation outcome — fix per reject_details and re-upload under a NEW document_id (re-posting the same porting_order_id + document_id + document_type is a conflict: the stored verdict is preserved and no new validation is enqueued) — and is not guaranteed permanent: a later successful async pass can overwrite it. Transient async download failures preserve the stored verdict.
     *
     * @var value-of<ValidationStatus>|null $validationStatus
     */
    #[Optional(
        'validation_status',
        enum: ValidationStatus::class,
        nullable: true
    )]
    public ?string $validationStatus;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Omitted|RejectReason|value-of<RejectReason>|null $rejectReason
     * @param Omitted|ValidationStatus|value-of<ValidationStatus>|null $validationStatus
     * @param DocumentType|value-of<DocumentType>|null $documentType
     */
    public static function with(
        string|Omitted|null $rejectDetails = Omitted::VALUE,
        Omitted|RejectReason|string|null $rejectReason = Omitted::VALUE,
        Omitted|ValidationStatus|string|null $validationStatus = Omitted::VALUE,
        ?string $id = null,
        ?string $contentType = null,
        ?\DateTimeInterface $createdAt = null,
        ?string $documentID = null,
        DocumentType|string|null $documentType = null,
        ?string $filename = null,
        ?string $portingOrderID = null,
        ?string $recordType = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $contentType && $self['contentType'] = $contentType;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $documentID && $self['documentID'] = $documentID;
        null !== $documentType && $self['documentType'] = $documentType;
        null !== $filename && $self['filename'] = $filename;
        null !== $portingOrderID && $self['portingOrderID'] = $portingOrderID;
        null !== $recordType && $self['recordType'] = $recordType;
        Omitted::VALUE !== $rejectDetails && $self['rejectDetails'] = $rejectDetails;
        Omitted::VALUE !== $rejectReason && $self['rejectReason'] = $rejectReason;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        Omitted::VALUE !== $validationStatus && $self['validationStatus'] = $validationStatus;

        return $self;
    }

    /**
     * Uniquely identifies this additional document.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The content type of the related document.
     */
    public function withContentType(string $contentType): self
    {
        $self = clone $this;
        $self['contentType'] = $contentType;

        return $self;
    }

    /**
     * ISO 8601 formatted date indicating when the resource was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Identifies the associated document.
     */
    public function withDocumentID(string $documentID): self
    {
        $self = clone $this;
        $self['documentID'] = $documentID;

        return $self;
    }

    /**
     * Identifies the type of additional document.
     *
     * @param DocumentType|value-of<DocumentType> $documentType
     */
    public function withDocumentType(DocumentType|string $documentType): self
    {
        $self = clone $this;
        $self['documentType'] = $documentType;

        return $self;
    }

    /**
     * The filename of the related document.
     */
    public function withFilename(string $filename): self
    {
        $self = clone $this;
        $self['filename'] = $filename;

        return $self;
    }

    /**
     * Identifies the associated porting order.
     */
    public function withPortingOrderID(string $portingOrderID): self
    {
        $self = clone $this;
        $self['portingOrderID'] = $portingOrderID;

        return $self;
    }

    /**
     * Identifies the type of the resource.
     */
    public function withRecordType(string $recordType): self
    {
        $self = clone $this;
        $self['recordType'] = $recordType;

        return $self;
    }

    /**
     * Human-readable detail matching reject_reason; null unless validation_status is rejected.
     */
    public function withRejectDetails(?string $rejectDetails): self
    {
        $self = clone $this;
        $self['rejectDetails'] = $rejectDetails;

        return $self;
    }

    /**
     * Structured reason the document was rejected; null unless validation_status is rejected. other is used only for documents too large for automated processing (upload a smaller file or contact support).
     *
     * @param RejectReason|value-of<RejectReason>|null $rejectReason
     */
    public function withRejectReason(
        RejectReason|string|null $rejectReason
    ): self {
        $self = clone $this;
        $self['rejectReason'] = $rejectReason;

        return $self;
    }

    /**
     * ISO 8601 formatted date indicating when the resource was updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Document validation outcome. pending: the document passed sync checks and awaits a possible async AI verdict, or sync validation failed open on a newly inserted row (transient download error or unexpected exception — sync checks not known to have passed). An async verdict is possible only when the porting order is not in draft status, the document_validation_worker feature flag is enabled, the document type is invoice or csr, the row is not a re-upload conflict, and enqueue succeeded — otherwise the row keeps its sync verdict (pending stays pending; rejected stays rejected). Sync validation produces only pending or rejected; validated and validated_with_warnings are produced exclusively by the async validator. rejected is the document's most recent validation outcome — fix per reject_details and re-upload under a NEW document_id (re-posting the same porting_order_id + document_id + document_type is a conflict: the stored verdict is preserved and no new validation is enqueued) — and is not guaranteed permanent: a later successful async pass can overwrite it. Transient async download failures preserve the stored verdict.
     *
     * @param ValidationStatus|value-of<ValidationStatus>|null $validationStatus
     */
    public function withValidationStatus(
        ValidationStatus|string|null $validationStatus
    ): self {
        $self = clone $this;
        $self['validationStatus'] = $validationStatus;

        return $self;
    }
}
