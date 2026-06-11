<?php

namespace wcf\acp\form;

use wcf\data\product\ProductAction;
use wcf\system\exception\NamedUserException;
use wcf\system\file\upload\UploadFile;
use wcf\system\form\builder\container\FormContainer;
use wcf\system\form\builder\field\BooleanFormField;
use wcf\system\form\builder\field\IntegerFormField;
use wcf\system\form\builder\container\wysiwyg\WysiwygFormContainer;
use wcf\system\form\builder\field\MultilineTextFormField;
use wcf\system\form\builder\field\SingleSelectionFormField;
use wcf\system\form\builder\field\TextFormField;
use wcf\system\form\builder\field\UploadFormField;
use wcf\system\product\ProductCategoryHelper;
use wcf\system\product\ProductImageUploadHandler;
use wcf\form\AbstractFormBuilderForm;

abstract class AbstractProductForm extends AbstractFormBuilderForm
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $objectActionClass = ProductAction::class;

    #[\Override]
    protected function createForm()
    {
        parent::createForm();

        $this->form->appendChildren([
            FormContainer::create('data')
                ->label('wcf.global.form.data')
                ->appendChildren([
                    TextFormField::create('title')
                        ->label('wbb.shop.product.title')
                        ->required()
                        ->autoFocus(),
                    MultilineTextFormField::create('shortDescription')
                        ->label('wbb.shop.product.shortDescription'),
                    WysiwygFormContainer::create('description')
                        ->label('wbb.shop.product.description')
                        ->description('wbb.shop.product.description.description')
                        ->messageObjectType('de.wbbsupport.wsc.shop.product.description')
                        ->enablePreviewButton(false),
                    TextFormField::create('packageIdentifier')
                        ->label('wbb.shop.product.packageIdentifier')
                        ->description('wbb.shop.product.packageIdentifier.description'),
                    IntegerFormField::create('price')
                        ->label('wbb.shop.product.price')
                        ->description('wbb.shop.product.price.description')
                        ->minimum(0)
                        ->value(0),
                    SingleSelectionFormField::create('productType')
                        ->label('wbb.shop.product.type')
                        ->options([
                            'download' => 'wbb.shop.product.type.download',
                            'membership' => 'wbb.shop.product.type.membership',
                            'free' => 'wbb.shop.product.type.free',
                        ])
                        ->required()
                        ->value('download'),
                    IntegerFormField::create('membershipID')
                        ->label('wbb.shop.product.membershipID')
                        ->description('wbb.shop.product.membershipID.description')
                        ->minimum(0)
                        ->value(0),
                    IntegerFormField::create('membershipDuration')
                        ->label('wbb.shop.product.membershipDuration')
                        ->description('wbb.shop.product.membershipDuration.description')
                        ->minimum(0)
                        ->value(0),
                    SingleSelectionFormField::create('categoryID')
                        ->label('wbb.shop.product.categoryID')
                        ->options(ProductCategoryHelper::getOptionsForSelect())
                        ->value(0),
                    IntegerFormField::create('showOrder')
                        ->label('wbb.shop.product.showOrder')
                        ->minimum(0)
                        ->value(0),
                    BooleanFormField::create('isFeatured')
                        ->label('wbb.shop.product.isFeatured'),
                    BooleanFormField::create('isDisabled')
                        ->label('wbb.shop.product.isDisabled'),
                ]),
            FormContainer::create('images')
                ->label('wbb.shop.product.images')
                ->appendChildren([
                    UploadFormField::create('coverImage')
                        ->label('wbb.shop.image.type.cover')
                        ->description('wbb.shop.image.file.description')
                        ->maximum(1)
                        ->imageOnly()
                        ->allowSvgImage(),
                    UploadFormField::create('galleryImages')
                        ->label('wbb.shop.image.type.gallery')
                        ->description('wbb.shop.product.galleryImages.description')
                        ->maximum(10)
                        ->imageOnly()
                        ->allowSvgImage(),
                ]),
        ]);
    }

    #[\Override]
    public function save()
    {
        parent::save();

        $productID = $this->getSavedProductID();
        if ($productID <= 0) {
            return;
        }

        $this->processImageUploads($productID);
    }

    private function getSavedProductID(): int
    {
        if ($this->formObject !== null && $this->formObject->getObjectID()) {
            return $this->formObject->getObjectID();
        }

        if (!empty($this->objectIDs[0])) {
            return (int) $this->objectIDs[0];
        }

        if (!empty($this->returnValues['returnValues']['objectIDs'][0])) {
            return (int) $this->returnValues['returnValues']['objectIDs'][0];
        }

        return 0;
    }

    private function processImageUploads(int $productID): void
    {
        $formData = $this->form->getData();
        $handler = new ProductImageUploadHandler();

        $this->processUploadField(
            $handler,
            $productID,
            $this->getUploadFieldData($formData, 'coverImage'),
            'cover',
            true,
        );

        $this->processUploadField(
            $handler,
            $productID,
            $this->getUploadFieldData($formData, 'galleryImages'),
            'gallery',
            false,
        );
    }

    private function getUploadFieldData(array $formData, string $fieldName): mixed
    {
        if (isset($formData[$fieldName])) {
            return $formData[$fieldName];
        }

        if (isset($formData['images'][$fieldName])) {
            return $formData['images'][$fieldName];
        }

        return [];
    }

    /**
     * @param list<UploadFile>|UploadFile|null $uploadFiles
     */
    private function processUploadField(
        ProductImageUploadHandler $handler,
        int $productID,
        mixed $uploadFiles,
        string $imageType,
        bool $setAsCover,
    ): void {
        if ($uploadFiles === null || $uploadFiles === []) {
            return;
        }

        if ($uploadFiles instanceof UploadFile) {
            $uploadFiles = [$uploadFiles];
        }

        if (!\is_array($uploadFiles)) {
            return;
        }

        foreach ($uploadFiles as $uploadFile) {
            if (!$uploadFile instanceof UploadFile) {
                continue;
            }

            try {
                $handler->uploadFromUploadFile(
                    $productID,
                    $uploadFile,
                    $imageType,
                    '',
                    $setAsCover,
                );
            } catch (NamedUserException $e) {
                throw $e;
            }
        }
    }
}
