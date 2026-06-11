<?php

namespace wcf\data\product;

use wcf\data\like\ILikeObjectTypeProvider;
use wcf\data\like\object\ILikeObject;
use wcf\data\object\type\AbstractObjectTypeProvider;
use wcf\system\like\IViewableLikeProvider;
use wcf\system\WCF;
use wcf\util\StringUtil;

/**
 * @extends AbstractObjectTypeProvider<LikeableProduct, ProductList>
 */
class LikeableProductProvider extends AbstractObjectTypeProvider implements
    ILikeObjectTypeProvider,
    IViewableLikeProvider
{
    public $className = Product::class;

    public $listClassName = ProductList::class;

    public $decoratorClassName = LikeableProduct::class;

    public function checkPermissions(ILikeObject $object)
    {
        /** @var LikeableProduct $object */
        return $object->productID > 0 && !$object->isDisabled;
    }

    public function prepare(array $likes)
    {
        $productIDs = [];
        foreach ($likes as $like) {
            $productIDs[] = $like->objectID;
        }

        $productList = new ProductList();
        $productList->setObjectIDs($productIDs);
        $productList->readObjects();
        $products = $productList->getObjects();

        foreach ($likes as $like) {
            if (!isset($products[$like->objectID])) {
                continue;
            }

            /** @var Product $product */
            $product = $products[$like->objectID];
            if ($product->isDisabled) {
                continue;
            }

            $like->setIsAccessible();
            $like->setTitle(WCF::getLanguage()->getDynamicVariable('wbb.shop.reaction.title', [
                'product' => $product,
                'reaction' => $like,
            ]));
            $like->setDescription(StringUtil::encodeHTML($product->title));
        }
    }
}
