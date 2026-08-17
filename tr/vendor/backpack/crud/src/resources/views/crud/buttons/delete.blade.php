@if ($crud->hasAccess('delete'))
	<a href="javascript:void(0)" 
	   onclick="deleteEntry(this)" 
	   data-route="{{ url($crud->route.'/'.$entry->getKey()) }}" 
	   class="btn btn-sm btn-link">
	   <i class="fa fa-trash"></i> Sil
	</a>
@endif
