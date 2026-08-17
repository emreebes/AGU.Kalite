<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\FeatureRequest as StoreRequest;
// VALIDATION: change the requests to match your own file names if you need form validation
use Backpack\CRUD\app\Http\Controllers\CrudController;

class FeatureCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CloneOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\BulkCloneOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\BulkDeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        $this->crud->setModel('App\Models\Feature');
        $this->crud->setRoute(config('backpack.base.route_prefix').'/feature');
        $this->crud->setEntityNameStrings('feature', 'features');
    }

    protected function setupListOperation()
    {
        $this->crud->addColumns(['title', 'description', 'status']);
    }

    protected function setupCreateOperation()
    {
        $this->crud->setValidation(StoreRequest::class);
        
        $this->crud->addField([
            'name' => 'title',
            'label' => 'Title',
            'type' => 'text',
            'placeholder' => 'Feature title here',
        ]);

        $this->crud->addField([
            'name' => 'description',
            'label' => 'Description',
            'type' => 'textarea',
            'placeholder' => 'Feature description here',
        ]);

        $this->crud->addField([
            'label' => 'Icon',
            'type' => 'select2',
            'name' => 'icon_id',
            'entity' => 'icon',
            'attribute' => 'name',
        ]);

        $this->crud->addField([
            'name' => 'color',
            'label' => 'Color',
            'type' => 'text',
            'placeholder' => 'Color name here',
        ]);

        $this->crud->addField([
            'name' => 'link',
            'label' => 'Link',
            'type' => 'text',
            'placeholder' => 'Feature link here',
        ]);

        $this->crud->addField([
            'name' => 'sort',
            'label' => 'Sort',
            'type' => 'text',
        ]);

        $this->crud->addField([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'enum',
        ]);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}


