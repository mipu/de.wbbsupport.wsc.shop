{include file='header' __disableEncoding=true}

<div class="section">
	<header class="boxHeadline"><h2>VieCode Shop Import</h2></header>
	<div class="boxContainer">
		{if !$vieCodeInstalled}
			<p class="error">{lang}wbb.shop.importer.viecode.notFound{/lang}</p>
			<p>{lang}wbb.shop.importer.viecode.hint{/lang}</p>
		{else}
			{if $importStats}
				<p class="success">{lang}wbb.shop.importer.completed{/lang}</p>
				<ul>
					<li>{lang}wbb.shop.importer.stats.categories{/lang}: {$importStats.categories} ({lang}wbb.shop.importer.stats.skipped{/lang}: {$importStats.categoriesSkipped})</li>
					<li>{lang}wbb.shop.importer.stats.products{/lang}: {$importStats.products}</li>
					<li>{lang}wbb.shop.importer.stats.productContent{/lang}: {$importStats.productContentUpdated}</li>
					<li>{lang}wbb.shop.importer.stats.packages{/lang}: {$importStats.packages} ({lang}wbb.shop.importer.stats.packagesMissing{/lang}: {$importStats.packagesMissing}, {lang}wbb.shop.importer.stats.skipped{/lang}: {$importStats.packagesSkipped})</li>
					<li>{lang}wbb.shop.importer.stats.images{/lang}: {$importStats.images} ({lang}wbb.shop.importer.stats.imagesMissing{/lang}: {$importStats.imagesMissing}, {lang}wbb.shop.importer.stats.skipped{/lang}: {$importStats.imagesSkipped})</li>
					<li>{lang}wbb.shop.importer.stats.features{/lang}: {$importStats.features}</li>
					<li>{lang}wbb.shop.importer.stats.productPages{/lang}: {$importStats.productPages} ({lang}wbb.shop.importer.stats.skipped{/lang}: {$importStats.extrasSkipped})</li>
					<li>{lang}wbb.shop.importer.stats.coupons{/lang}: {$importStats.coupons}</li>
					<li>{lang}wbb.shop.importer.stats.memberships{/lang}: {$importStats.memberships}</li>
					<li>{lang}wbb.shop.importer.stats.licenses{/lang}: {$importStats.licenses}</li>
					<li>{lang}wbb.shop.importer.stats.orders{/lang}: {$importStats.orders} ({lang}wbb.shop.importer.stats.skipped{/lang}: {$importStats.ordersSkipped})</li>
					<li>{lang}wbb.shop.importer.stats.orderItems{/lang}: {$importStats.orderItems}</li>
					<li>{lang}wbb.shop.importer.stats.invoices{/lang}: {$importStats.invoices}</li>
					<li>{lang}wbb.shop.importer.stats.userMemberships{/lang}: {$importStats.userMemberships}</li>
				</ul>
			{/if}

			<form method="post">
				{csrfToken}
				<fieldset>
					<legend>{lang}wbb.shop.importer.section.products{/lang}</legend>
					<label><input type="checkbox" name="importProducts" value="1" checked> {lang}wbb.shop.importer.importProducts{/lang}</label><br>
					<label><input type="checkbox" name="importProductContent" value="1" checked> {lang}wbb.shop.importer.importProductContent{/lang}</label><br>
					<label><input type="checkbox" name="importProductPackages" value="1" checked> {lang}wbb.shop.importer.importProductPackages{/lang}</label><br>
					<label><input type="checkbox" name="importProductImages" value="1" checked> {lang}wbb.shop.importer.importProductImages{/lang}</label><br>
					<label><input type="checkbox" name="importProductFeatures" value="1" checked> {lang}wbb.shop.importer.importProductFeatures{/lang}</label><br>
					<label><input type="checkbox" name="importProductPages" value="1" checked> {lang}wbb.shop.importer.importProductPages{/lang}</label><br>
					<small>{lang}wbb.shop.importer.importProductPackages.hint{/lang}</small><br>
					<small>{lang}wbb.shop.importer.importProductImages.hint{/lang}</small>
				</fieldset>
				<fieldset>
					<legend>{lang}wbb.shop.importer.section.masterData{/lang}</legend>
					<label><input type="checkbox" name="importCategories" value="1" checked> {lang}wbb.shop.importer.importCategories{/lang}</label><br>
					<label><input type="checkbox" name="importCoupons" value="1" checked> {lang}wbb.shop.importer.importCoupons{/lang}</label><br>
					<label><input type="checkbox" name="importMemberships" value="1" checked> {lang}wbb.shop.importer.importMemberships{/lang}</label><br>
					<label><input type="checkbox" name="importLicenses" value="1" checked> {lang}wbb.shop.importer.importLicenses{/lang}</label><br>
				</fieldset>
				<fieldset>
					<legend>{lang}wbb.shop.importer.section.orders{/lang}</legend>
					<label><input type="checkbox" name="importOrders" value="1" checked> {lang}wbb.shop.importer.importOrders{/lang}</label><br>
					<label><input type="checkbox" name="importInvoices" value="1" checked> {lang}wbb.shop.importer.importInvoices{/lang}</label><br>
					<label><input type="checkbox" name="importUserMemberships" value="1" checked> {lang}wbb.shop.importer.importUserMemberships{/lang}</label><br>
				</fieldset>
				<button type="submit" name="import" value="1" class="button primary">{lang}wbb.shop.importer.start{/lang}</button>
			</form>

			<p class="info">{lang}wbb.shop.importer.recommendation{/lang}</p>
		{/if}
	</div>
</div>

{include file='footer'}
