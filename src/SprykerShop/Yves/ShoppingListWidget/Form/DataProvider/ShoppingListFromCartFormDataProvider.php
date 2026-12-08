<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ShoppingListWidget\Form\DataProvider;

use Generated\Shared\Transfer\ShoppingListCollectionTransfer;
use Generated\Shared\Transfer\ShoppingListFromCartRequestTransfer;
use Generated\Shared\Transfer\ShoppingListTransfer;
use Spryker\Yves\Kernel\PermissionAwareTrait;
use SprykerShop\Yves\ShoppingListWidget\Dependency\Client\ShoppingListWidgetToShoppingListClientInterface;
use SprykerShop\Yves\ShoppingListWidget\Dependency\Client\ShoppingListWidgetToShoppingListSessionClientInterface;
use SprykerShop\Yves\ShoppingListWidget\Form\ShoppingListFromCartForm;

class ShoppingListFromCartFormDataProvider
{
    use PermissionAwareTrait;

    /**
     * @var string
     */
    protected const GLOSSARY_KEY_CART_ADD_TO_SHOPPING_LIST_FORM_ADD_NEW = 'cart.add-to-shopping-list.form.add_new';

    /**
     * @var \SprykerShop\Yves\ShoppingListWidget\Dependency\Client\ShoppingListWidgetToShoppingListClientInterface
     */
    protected $shoppingListClient;

    protected ?ShoppingListWidgetToShoppingListSessionClientInterface $shoppingListSessionClient = null;

    public function __construct(
        ShoppingListWidgetToShoppingListClientInterface $shoppingListClient,
        ?ShoppingListWidgetToShoppingListSessionClientInterface $shoppingListSessionClient = null
    ) {
        $this->shoppingListClient = $shoppingListClient;
        $this->shoppingListSessionClient = $shoppingListSessionClient;
    }

    public function getData(?int $idQuote): ShoppingListFromCartRequestTransfer
    {
        return (new ShoppingListFromCartRequestTransfer())
            ->setIdQuote($idQuote)
            ->setShoppingListName(null);
    }

    /**
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        return [
            'data_class' => ShoppingListFromCartRequestTransfer::class,
            ShoppingListFromCartForm::OPTION_SHOPPING_LISTS => $this->getShoppingListCollection(),
        ];
    }

    /**
     * @return array<string, int|string|null>
     */
    protected function getShoppingListCollection(): array
    {
        $shoppingListCollection = [];
        $shoppingListTransferCollection = $this->getCustomerShoppingListCollection()->getShoppingLists();

        $shoppingListCollection[static::GLOSSARY_KEY_CART_ADD_TO_SHOPPING_LIST_FORM_ADD_NEW] = '';
        foreach ($shoppingListTransferCollection as $shoppingListTransfer) {
            if ($this->can('WriteShoppingListPermissionPlugin', $shoppingListTransfer->getIdShoppingList())) {
                $shoppingListCollection[$this->generateShoppingListName($shoppingListTransfer)] = $shoppingListTransfer->getIdShoppingList();
            }
        }

        return $shoppingListCollection;
    }

    protected function getCustomerShoppingListCollection(): ShoppingListCollectionTransfer
    {
        if ($this->shoppingListSessionClient === null) {
            return $this->shoppingListClient->getCustomerShoppingListCollection();
        }

        return $this->shoppingListSessionClient->getCustomerShoppingListCollection();
    }

    protected function generateShoppingListName(ShoppingListTransfer $shoppingListTransfer): string
    {
        return sprintf('%s (%s)', $shoppingListTransfer->getName(), $shoppingListTransfer->getOwner());
    }
}
