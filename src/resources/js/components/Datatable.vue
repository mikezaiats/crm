<template>
	<div class="table-responsive" :style="{ opacity: loading ? 0.5 : 1 }">
		<div class="bootstrap-table bootstrap4">

			<div class="fixed-table-container" style="padding-bottom: 0px;">

				<div class="fixed-table-body">

					<table class="table">
						<thead>
							<tr>
								<th v-for="column in columns" :key="column.value" @click="sort(column)">
									<div class="th-inner ">{{ column.text }} <i v-if="sortBy === column.value"
											:class="sortIcon"></i></div>
									<div class="fht-cell"></div>
								</th>

							</tr>
						</thead>
						<tbody>
							<tr v-for="(item, i) in calculatedItems" :key="item.symbol" :data-index="i">
								<td v-for="col in columns" :key="'td-' + col.value">
									<slot :name="`item.${col.value}`" v-bind="{ item, col, value: item[col.value] }">{{
										item[col.value] }}</slot>
								</td>
							</tr>
							<tr v-if="calculatedItems && !calculatedItems.length">
								<td :colspan="columns.length" class="text-center"> No data available in table</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
		<nav aria-label="Page navigation" v-if="calculatedItems && calculatedItems.length">
			<ul class="pagination justify-content-center pagination-separate pagination-curved">
				<li class="page-item " :class="{ disabled: page === 1 }"><a href="#" aria-label="Previous" class="page-link"
						@click="$dispatch('update:page', page - 1 || 1)"><span aria-hidden="true">«</span> <span
							class="sr-only">Previous</span></a></li>

				<li v-for="pageNum in pages" :key="'page-' + pageNum" class="page-item " :class="{ active: pageNum === page }">
					<a @click="$dispatch('update:page', pageNum)" href="#" class="page-link">{{ pageNum }}</a>
				</li>

				<li class="page-item " :class="{ disabled: page === pages }"><a href="#"
						@click="$dispatch('update:page', page + 1)" aria-label="Next" class="page-link"><span
							aria-hidden="true">»</span> <span class="sr-only">Next</span></a></li>
			</ul>
		</nav>
		<div class="text-center small mb-1">
			Showing results ({{ ((page - 1) * perPage) + 1 }} - {{ ((page - 1) * perPage) + perPage }}) / {{ items.length }}
		</div>
	</div>
</template>

<script>
export default {
	props: {
		items: {
			type: Array,
			required: true
		},
		columns: {
			type: Array,
			required: true
		},
		page: {
			type: Number,
			required: true
		},
		perPage: {
			type: Number,
			required: true
		},
		sortDirection: {
			type: String,
			required: true
		},
		sortBy: {
			type: String,
			required: true
		},
		search: {
			type: String,
			required: false
		},
		loading: {
			type: Boolean,
			required: false
		}

	},
	computed: {

		calculatedItems() {
			let from = (this.page - 1) * this.perPage;
			let to = this.page * this.perPage;

			if (!this.search) {
				return this.items.slice(from, to);
			}

			return this.items.filter((stock) => {
				return stock.symbol?.toLowerCase().includes(this.search.toLowerCase())
					|| stock.company_name.toLowerCase().includes(this.search.toLowerCase());
			}).slice(from, to);
		},
		sortIcon() {
			if (this.sortDirection === 'ASC') {
				return 'las la-angle-down';
			} else if (this.sortDirection === 'DESC') {
				return 'las la-angle-up';
			} else {
				return '';
			}
		},
		pages() {
			return Math.ceil(this.items.length / this.perPage);
		}

	},
	methods: {
		sort(column) {
			if (this.sortBy === column.value) {
				this.sortDirection = this.sortDirection === 'ASC' ?

					this.$dispatch('update:sortDirection', 'DESC')
					:
					this.$dispatch('update:sortDirection', 'ASC');
			} else {
				this.sortDirection = 'ASC';
			}
			this.$dispatch('update:sortBy', column.value);

			this.$dispatch('sorted');
		}
	}
}

</script>
