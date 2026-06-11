{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline">

		<h2>{$product->title} – {lang}wbb.shop.feature.manage{/lang}</h2>

		<nav class="boxHeadlineNavigation">

			<a href="{link controller='ProductEdit' id=$product->productID}{/link}" class="button">{lang}wbb.shop.product.edit{/lang}</a>

			<a href="{link controller='ProductSubpage' id=$product->productID}{/link}" class="button">{lang}wbb.shop.subpage.manage{/lang}</a>

			<a href="{link controller='ProductList'}{/link}" class="button">{lang}wbb.shop.product.backToList{/lang}</a>

		</nav>

	</header>

	<div class="boxContainer">

		{if $successMessage}<p class="success">{$successMessage}</p>{/if}

		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}



		<h3>{lang}wbb.shop.feature.list{/lang}</h3>

		{if $features|count}

			<table class="table">

				<thead>

					<tr>

						<th>{lang}wbb.shop.feature.title{/lang}</th>

						<th>{lang}wbb.shop.feature.description{/lang}</th>

						<th>{lang}wbb.shop.feature.showOrder{/lang}</th>

						<th></th>

					</tr>

				</thead>

				<tbody>

					{foreach from=$features item=feature}

						<tr>

							<td>{$feature->title}</td>

							<td>{$feature->description}</td>

							<td>{$feature->showOrder}</td>

							<td class="columnButtons">

								<a href="{link controller='ProductFeature' id=$product->productID}editFeature={$feature->featureID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>

								<form method="post" class="inline" data-confirm-message="{lang}wbb.shop.feature.deleteConfirm{/lang}">

									{csrfToken}

									<input type="hidden" name="deleteFeatureID" value="{$feature->featureID}">

									<button type="submit" class="button small">{lang}wcf.global.button.delete{/lang}</button>

								</form>

							</td>

						</tr>

					{/foreach}

				</tbody>

			</table>

		{else}

			<p class="info">{lang}wbb.shop.feature.none{/lang}</p>

		{/if}



		<h3>{if $editFeatureID}{lang}wbb.shop.feature.edit{/lang}{else}{lang}wbb.shop.feature.add{/lang}{/if}</h3>

		<form method="post">

			{csrfToken}

			{if $editFeatureID}
				<input type="hidden" name="updateFeatureID" value="{$editFeatureID}">
			{else}
				<input type="hidden" name="addFeature" value="1">
			{/if}
			<dl>
				<dt>{lang}wbb.shop.feature.title{/lang}</dt>
				<dd><input type="text" name="title" class="long" required value="{if $editFeature}{$editFeature->title}{/if}"></dd>
				<dt>{lang}wbb.shop.feature.description{/lang}</dt>
				<dd><textarea name="description" rows="3" class="long">{if $editFeature}{$editFeature->description}{/if}</textarea></dd>
				<dt>{lang}wbb.shop.feature.showOrder{/lang}</dt>
				<dd><input type="number" name="showOrder" min="0" value="{if $editFeature}{$editFeature->showOrder}{else}0{/if}"></dd>

			</dl>

			<button type="submit" class="button primary">{lang}wcf.global.button.submit{/lang}</button>

		</form>

	</div>

</div>



{include file='footer'}

