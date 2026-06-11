{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline">

		<h2>{lang}wcf.acp.menu.link.wbb.shop.coupon.list{/lang}</h2>

		<nav class="boxHeadlineNavigation">

			<a href="{link controller='CouponAdd'}{/link}" class="button primary">{lang}wbb.shop.coupon.add{/lang}</a>

		</nav>

	</header>

	<div class="boxContainer">

		<table class="table">

			<thead>

				<tr>

					<th>{lang}wbb.shop.coupon.code{/lang}</th>

					<th>{lang}wbb.shop.coupon.discountType{/lang}</th>

					<th>{lang}wbb.shop.coupon.discountValue{/lang}</th>

					<th>{lang}wbb.shop.coupon.redemptions{/lang}</th>

					<th>{lang}wbb.shop.coupon.status{/lang}</th>

					<th></th>

				</tr>

			</thead>

			<tbody>

				{foreach from=$objects item=coupon}

					<tr>

						<td><code>{$coupon->code}</code></td>

						<td>{lang}wbb.shop.coupon.discountType.{$coupon->discountType}{/lang}</td>

						<td>{$coupon->getFormattedDiscountValue()}</td>

						<td>{$coupon->redemptionCount}{if $coupon->maxRedemptions} / {$coupon->maxRedemptions}{/if}</td>

						<td>{if $coupon->isDisabled}<span class="badge red">{lang}wbb.shop.coupon.status.disabled{/lang}</span>{else}<span class="badge green">{lang}wbb.shop.coupon.status.active{/lang}</span>{/if}</td>

						<td class="columnButtons">

							<a href="{link controller='CouponEdit' id=$coupon->couponID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>

						</td>

					</tr>

				{foreachelse}

					<tr><td colspan="6" class="info">{lang}wbb.shop.coupon.none{/lang}</td></tr>

				{/foreach}

			</tbody>

		</table>

	</div>

</div>



{include file='footer'}

