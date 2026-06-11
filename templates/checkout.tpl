{include file='header'}

<div class="section">
	<header class="boxHeadline"><h2>Kasse</h2></header>
	<div class="boxContainer">
		{if $successMessage}
			<p class="success">{$successMessage}</p>
		{/if}

		{if $order}
			<h3>Bestellung {$order->orderNumber}</h3>
			<p>Status: {$order->status}</p>
			<p>Gesamt: {$order->getFormattedTotal()}</p>

			{if $order->status == 'awaiting_payment' && $order->paymentMethod == 'banktransfer'}
				<div class="box48">
					<h4>{lang}wbb.shop.payment.banktransfer{/lang}</h4>
					<p>Bitte überweisen Sie den Betrag mit dem Verwendungszweck <strong>{$order->orderNumber}</strong>.</p>
					{if $bankDetails.accountHolder}<p>Kontoinhaber: {$bankDetails.accountHolder}</p>{/if}
					{if $bankDetails.iban}<p>IBAN: {$bankDetails.iban}</p>{/if}
					{if $bankDetails.bic}<p>BIC: {$bankDetails.bic}</p>{/if}
					{if $bankDetails.bankName}<p>Bank: {$bankDetails.bankName}</p>{/if}
				</div>
			{/if}
		{else}
			{if $cartItems|count}
				<form method="post" action="{link controller='Checkout' action='process'}{/link}">
					{csrfToken}
					<table class="table">
						{foreach from=$cartItems item=item}
							<tr>
								<td>{$item.product->title}</td>
								<td>{$item.product->getFormattedPrice()} × {$item.quantity}</td>
							</tr>
						{/foreach}
					</table>

					{if !$isFreeCheckout}
						<dl>
							<dt>Gutscheincode</dt>
							<dd><input type="text" name="couponCode" class="long"></dd>
							<dt>Zahlungsart</dt>
							<dd>
								<label><input type="radio" name="paymentMethod" value="banktransfer" checked> {lang}wbb.shop.payment.banktransfer{/lang}</label>
								{if $paypalEnabled}
									<label><input type="radio" name="paymentMethod" value="paypal"> {lang}wbb.shop.payment.paypal{/lang}</label>
								{/if}
							</dd>
						</dl>
					{/if}

					<button type="submit" class="button primary">{if $isFreeCheckout}{lang}wbb.shop.checkout.free.submit{/lang}{else}Bestellung abschicken{/if}</button>
				</form>
			{else}
				<p class="info">{lang}wbb.shop.checkout.error.emptyCart{/lang}</p>
			{/if}
		{/if}
	</div>
</div>

{include file='footer'}
