@if ($crud->hasAccess('delete'))
	<a href="javascript:void(0)" 
	   onclick="deleteEntry(this)" 
	   data-route="{{ request()->getBaseUrl().'/'.$crud->route.'/'.$entry->getKey() }}" 
	   class="btn btn-sm btn-link">
	   <i class="fa fa-trash"></i> Sil
	</a>
@endif

@push('after_scripts')
<script>
	if (typeof deleteEntry != 'function') {
		function deleteEntry(button) {
			var button = $(button);
			var route = button.attr('data-route');

			swal({
				title: "{!! trans('backpack::base.warning') !!}",
				text: "{!! trans('backpack::crud.delete_confirm') !!}",
				icon: "warning",
				buttons: {
					cancel: {
						text: "{!! trans('backpack::crud.cancel') !!}",
						value: null,
						visible: true,
						className: "bg-secondary",
						closeModal: true,
					},
					delete: {
						text: "{!! trans('backpack::crud.delete') !!}",
						value: true,
						visible: true,
						className: "bg-danger",
					}
				},
			}).then((value) => {
				if (!value) {
					return;
				}

				$.ajax({
					url: route,
					type: 'DELETE',
					success: function(result) {
						if (typeof crud !== 'undefined' && crud.table) {
							crud.table.ajax.reload();
						}

						new Noty({
							type: "success",
							text: "{!! trans('backpack::crud.delete_confirmation_title') !!}"
						}).show();
					},
					error: function(result) {
						var message = "{!! trans('backpack::crud.delete_confirmation_not_title') !!}";

						if (result.responseJSON && result.responseJSON.message) {
							message = result.responseJSON.message;
						}

						new Noty({
							type: "warning",
							text: message
						}).show();
					}
				});
			});
		}
	}
</script>
@endpush
