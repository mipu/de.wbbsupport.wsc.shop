{include file='header' __disableEncoding=true}

<div class="section">
	<header class="boxHeadline"><h2>{lang}wcf.acp.menu.link.wbb.shop.order.list{/lang}</h2></header>
	<div class="boxContainer">
		<table class="table">
			<thead>
				<tr>
					<th>{lang}wbb.shop.order.number{/lang}</th>
					<th>{lang}wbb.shop.order.userID{/lang}</th>
					<th>{lang}wbb.shop.order.status{/lang}</th>
					<th>{lang}wbb.shop.order.total{/lang}</th>
					<th>{lang}wbb.shop.order.date{/lang}</th>
				</tr>
			</thead>
			<tbody>
				{foreach from=$objects item=order}
					<tr>
						<td><a href="{link controller='OrderEdit' id=$order->orderID}{/link}">{$order->orderNumber}</a></td>
						<td>{$order->userID}</td>
						<td>{$order->status}</td>
						<td>{$order->getFormattedTotal()}</td>
						<td>{time time=$order->time type='plainDate'}</td>
					</tr>
				{foreachelse}
					<tr><td colspan="5" class="info">{lang}wbb.shop.order.none{/lang}</td></tr>
				{/foreach}
			</tbody>
		</table>
	</div>
</div>

{include file='footer'}
