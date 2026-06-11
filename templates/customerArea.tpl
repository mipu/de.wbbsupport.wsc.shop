{include file='header'}
{include file='wbbShopStyle'}

<div class="section wbbShop">
	<header class="boxHeadline"><h2>{lang}wbb.shop.customer.area{/lang}</h2></header>
	<div class="boxContainer">
		<h3>{lang}wbb.shop.customer.orders{/lang}</h3>
		{if $orders|count}
			<table class="table">
				<thead><tr><th>{lang}wbb.shop.order.number{/lang}</th><th>{lang}wbb.shop.order.date{/lang}</th><th>{lang}wbb.shop.order.status{/lang}</th><th>{lang}wbb.shop.order.total{/lang}</th></tr></thead>
				<tbody>
					{foreach from=$orders item=order}
						<tr>
							<td>{$order->orderNumber}</td>
							<td>{time time=$order->time type='plainDate'}</td>
							<td>{$order->status}</td>
							<td>{$order->getFormattedTotal()}</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
		{else}
			<p class="info">{lang}wbb.shop.customer.orders.none{/lang}</p>
		{/if}

		<h3>{lang}wbb.shop.customer.invoices{/lang}</h3>
		{if $invoices|count}
			<table class="table">
				<thead><tr><th>{lang}wbb.shop.invoice.number{/lang}</th><th>{lang}wbb.shop.order.date{/lang}</th><th>{lang}wbb.shop.order.total{/lang}</th><th></th></tr></thead>
				<tbody>
					{foreach from=$invoices item=invoice}
						<tr>
							<td>{$invoice->invoiceNumber}</td>
							<td>{time time=$invoice->time type='plainDate'}</td>
							<td>{$invoice->getFormattedTotal()}</td>
							<td class="columnButtons">
								<a href="{link controller='InvoiceDownload' id=$invoice->invoiceID}{/link}" class="button small">{lang}wbb.shop.invoice.downloadPdf{/lang}</a>
							</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
		{else}
			<p class="info">{lang}wbb.shop.customer.invoices.none{/lang}</p>
		{/if}

		<h3>{lang}wbb.shop.customer.licenses{/lang}</h3>
		{if $licenses|count}
			<table class="table">
				<thead><tr><th>{lang}wbb.shop.license.package{/lang}</th><th>{lang}wbb.shop.license.key{/lang}</th><th>{lang}wbb.shop.license.serial{/lang}</th></tr></thead>
				<tbody>
					{foreach from=$licenses item=license}
						<tr>
							<td>{$license->packageIdentifier}</td>
							<td><code>{$license->licenseKey}</code></td>
							<td><code>{$license->serialNumber}</code></td>
						</tr>
					{/foreach}
				</tbody>
			</table>

			<div class="wbbShopPackageServerInfo">
				<p><strong>{lang}wbb.shop.packageserver.title{/lang}</strong></p>
				<p>{lang}wbb.shop.packageserver.intro{/lang}</p>
				<ol>
					<li>{lang}wbb.shop.packageserver.step1{/lang}</li>
					<li>{lang}wbb.shop.packageserver.step2{/lang} <code>{$packageServerUrl}</code></li>
					<li>{lang}wbb.shop.packageserver.step3{/lang}</li>
					<li>{lang}wbb.shop.packageserver.step4{/lang}</li>
				</ol>
			</div>
		{else}
			<p class="info">{lang}wbb.shop.customer.licenses.none{/lang}</p>
		{/if}
	</div>
</div>

{include file='footer'}
