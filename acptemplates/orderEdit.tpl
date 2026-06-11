{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline"><h2>Bestellung {$order->orderNumber}</h2></header>

	<div class="boxContainer">

		{if $successMessage}<p class="success">{$successMessage}</p>{/if}



		<dl>

			<dt>Status</dt><dd>{$order->status}</dd>

			<dt>Zahlungsart</dt><dd>{$order->paymentMethod}</dd>

			<dt>Gesamt</dt><dd>{$order->getFormattedTotal()}</dd>

		</dl>



		<h3>Positionen</h3>

		<table class="table">

			{foreach from=$orderItems item=item}

				<tr>

					<td>{$item.title}</td>

					<td>{$item.quantity}×</td>

					<td>{$item.formattedPrice}</td>

				</tr>

			{/foreach}

		</table>



		<h3>{lang}wbb.shop.invoice.plural{/lang}</h3>

		{if $invoices|count}

			<table class="table">

				<thead>

					<tr>

						<th>{lang}wbb.shop.invoice.number{/lang}</th>

						<th>{lang}wbb.shop.invoice.date{/lang}</th>

						<th>{lang}wbb.shop.invoice.status{/lang}</th>

						<th></th>

					</tr>

				</thead>

				<tbody>

					{foreach from=$invoices item=invoice}

						<tr>

							<td>{$invoice.invoiceNumber}</td>

							<td>{time time=$invoice.time type='plainDate'}</td>

							<td>{$invoice.status}</td>

							<td class="columnButtons">

								<a href="{link controller='InvoiceDownload' id=$invoice.invoiceID}{/link}" class="button small">{lang}wbb.shop.invoice.downloadPdf{/lang}</a>

							</td>

						</tr>

					{/foreach}

				</tbody>

			</table>

		{else}

			<p class="info">{lang}wbb.shop.invoice.none{/lang}</p>

		{/if}



		{if $order->status == 'awaiting_payment'}

			<form method="post">

				{csrfToken}

				<dl>

					<dt>Zahlungsreferenz</dt>

					<dd><input type="text" name="paymentReference" class="long"></dd>

				</dl>

				<button type="submit" name="markPaid" value="1" class="button primary">Als bezahlt markieren</button>

			</form>

		{/if}



		<form method="post" class="formSubmit" onsubmit="return confirm('{lang}wbb.shop.order.deleteConfirm{/lang}');">

			{csrfToken}

			<dl>
				<dt></dt>
				<dd>
					<label>
						<input type="checkbox" name="deleteRelatedData" value="1">
						{lang}wbb.shop.order.deleteRelatedData{/lang}
					</label>
					<small>{lang}wbb.shop.order.deleteRelatedData.description{/lang}</small>
				</dd>
			</dl>

			<button type="submit" name="deleteOrder" value="1" class="button jsTooltip" title="{lang}wbb.shop.order.delete{/lang}">{lang}wbb.shop.order.delete{/lang}</button>

		</form>

	</div>

</div>



{include file='footer'}

