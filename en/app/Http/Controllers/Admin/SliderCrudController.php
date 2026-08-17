<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SliderRequest as StoreRequest;
// VALIDATION: change the requests to match your own file names if you need form validation
use Backpack\CRUD\app\Http\Controllers\CrudController;

class SliderCrudController extends CrudController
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
        $this->crud->setModel('App\Models\Slider');
        $this->crud->setRoute(config('backpack.base.route_prefix').'/slider');
        $this->crud->setEntityNameStrings('slider', 'sliders');
    }

    protected function setupListOperation()
    {
        $this->crud->addColumns(['title', 'status']);
    }

    protected function setupCreateOperation()
    {
        $this->crud->setValidation(StoreRequest::class);
        
        $this->crud->addField([
            'name' => 'title',
            'label' => 'Title',
            'type' => 'text',
            'placeholder' => 'Your title here',
            'wrapperAttributes' => ['class' => 'form-group col-md-9']
        ]);
        $this->crud->addField([
            'name'        => 'show_title', // the name of the db column
            'label'       => '', // the input label
            'type'        => 'radio',
            'options'     => [ // the key will be stored in the db, the value will be shown as label;
                1 => "Show",
                0 => "Hide"
            ],
            // optional
            'inline'      => true, // show the radios all on the same line?
            'wrapperAttributes' => ['class' => 'form-group col-md-3']
        ]);
        $this->crud->addField([
            'name' => 'description',
            'label' => 'Description',
            'type' => 'textarea',
            'placeholder' => 'Your description here',
            'wrapperAttributes' => ['class' => 'form-group col-md-9']
        ]);
        $this->crud->addField([
            'name'        => 'show_description', // the name of the db column
            'label'       => '', // the input label
            'type'        => 'radio',
            'options'     => [ // the key will be stored in the db, the value will be shown as label;
                1 => "Show",
                0 => "Hide"
            ],
            // optional
            'inline'      => true, // show the radios all on the same line?
            'wrapperAttributes' => ['class' => 'form-group col-md-3']
        ]);
        $this->crud->addField([
            'name' => 'text_horizontal_align',
            'label' => 'Horizontal Align',
            'type' => 'enum',
            'wrapperAttributes' => ['class' => 'form-group col-md-6']
        ]);
        $this->crud->addField([
            'name' => 'text_vertical_align',
            'label' => 'Vertical Align',
            'type' => 'enum',
            'wrapperAttributes' => ['class' => 'form-group col-md-6']
        ]);
        $this->crud->addField([
            'name' => 'link',
            'label' => 'Link',
            'type' => 'text',
            'hint' => 'Internal slug. Ex: \'admin/page\' (no quotes) for \':url\'',
            // 'disabled' => 'disabled'
        ]);
        $this->crud->addField([
            'name' => 'image',
            'label' => 'Image',
            'type' => 'browse',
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


