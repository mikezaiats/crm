<template>
	<div>
		<div v-if="loading" class="loading-component" :style="{ minHeight }">
			<div class="lds-ring" :class="{ small }">
				<div></div>
				<div></div>
				<div></div>
				<div></div>
			</div>
		</div>
		<slot v-else />
	</div>
</template>

<script>
export default {
	props: {
		loading: {
			type: Boolean,
			default: true,
		},
		small: {
			type: Boolean,
			default: false,
		},
		minHeight: {
			type: String,
			default: "100px",
		},
	},
};
</script>

<style>
.loading-component {
	display: flex;
	align-items: center;
	justify-content: center;
}
</style>