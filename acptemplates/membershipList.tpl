{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline">

		<h2>{lang}wcf.acp.menu.link.wbb.shop.membership.list{/lang}</h2>

		<nav class="boxHeadlineNavigation">

			<a href="{link controller='MembershipAdd'}{/link}" class="button primary">{lang}wbb.shop.membership.add{/lang}</a>

		</nav>

	</header>

	<div class="boxContainer">

		<table class="table">

			<thead>

				<tr>

					<th>{lang}wbb.shop.membership.title{/lang}</th>

					<th>{lang}wbb.shop.membership.groupID{/lang}</th>

					<th>{lang}wbb.shop.membership.durationDays{/lang}</th>

					<th>{lang}wbb.shop.membership.price{/lang}</th>

					<th>{lang}wbb.shop.membership.status{/lang}</th>

					<th></th>

				</tr>

			</thead>

			<tbody>

				{foreach from=$objects item=membership}

					<tr>

						<td>{$membership->title}</td>

						<td>{$membership->groupID}</td>

						<td>{$membership->durationDays}</td>

						<td>{$membership->getFormattedPrice()}</td>

						<td>{if $membership->isDisabled}<span class="badge red">{lang}wbb.shop.membership.status.disabled{/lang}</span>{else}<span class="badge green">{lang}wbb.shop.membership.status.active{/lang}</span>{/if}</td>

						<td class="columnButtons">

							<a href="{link controller='MembershipEdit' id=$membership->membershipID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>

						</td>

					</tr>

				{foreachelse}

					<tr><td colspan="6" class="info">{lang}wbb.shop.membership.none{/lang}</td></tr>

				{/foreach}

			</tbody>

		</table>

	</div>

</div>



{include file='footer'}

