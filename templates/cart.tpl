{include file='header'}

<div class="section">
	<header class="boxHeadline"><h2>Warenkorb</h2></header>
	<div class="boxContainer">
		{if $cartItems|count}
			<table class="table">
				<thead>
					<tr>
						<th>Produkt</th>
						<th>Preis</th>
						<th>Menge</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					{foreach from=$cartItems item=item}
						<tr>
							<td>{$item.product->title}</td>
							<td>{$item.product->getFormattedPrice()}</td>
							<td>{$item.quantity}</td>
							<td>
								<form method="post" action="{link controller='Cart' action='remove'}{/link}" class="inline">
									<input type="hidden" name="productID" value="{$item.product->productID}">
									{csrfToken}
									<button type="submit" class="button small">Entfernen</button>
								</form>
							</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
			<p><strong>Gesamt: {$cartTotalFormatted}</strong></p>
			<a href="{link controller='Checkout'}{/link}" class="button primary">{lang}wbb.shop.cart.checkout{/lang}</a>
		{else}
			<p class="info">Ihr Warenkorb ist leer.</p>
		{/if}
	</div>
</div>

{include file='footer'}
