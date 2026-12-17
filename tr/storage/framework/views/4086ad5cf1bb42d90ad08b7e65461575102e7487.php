<?php if($crud->hasAccess('delete')): ?>
	<a href="javascript:void(0)" 
	   onclick="deleteEntry(this)" 
	   data-route="<?php echo e(request()->getBaseUrl().'/'.$crud->route.'/'.$entry->getKey()); ?>" 
	   class="btn btn-sm btn-link">
	   <i class="fa fa-trash"></i> Sil
	</a>
<?php endif; ?>

<?php $__env->startPush('after_scripts'); ?>
<script>
	if (typeof deleteEntry != 'function') {
		function deleteEntry(button) {
			var button = $(button);
			var route = button.attr('data-route');

			swal({
				title: "<?php echo trans('backpack::base.warning'); ?>",
				text: "<?php echo trans('backpack::crud.delete_confirm'); ?>",
				icon: "warning",
				buttons: {
					cancel: {
						text: "<?php echo trans('backpack::crud.cancel'); ?>",
						value: null,
						visible: true,
						className: "bg-secondary",
						closeModal: true,
					},
					delete: {
						text: "<?php echo trans('backpack::crud.delete'); ?>",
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
							text: "<?php echo trans('backpack::crud.delete_confirmation_title'); ?>"
						}).show();
					},
					error: function(result) {
						var message = "<?php echo trans('backpack::crud.delete_confirmation_not_title'); ?>";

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
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/emre/kalite_new/kalite/tr/resources/views/vendor/backpack/crud/buttons/delete.blade.php ENDPATH**/ ?>