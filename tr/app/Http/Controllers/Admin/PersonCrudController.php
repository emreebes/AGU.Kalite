<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PersonRequest as StoreRequest;
// VALIDATION: change the requests to match your own file names if you need form validation
use Backpack\CRUD\app\Http\Controllers\CrudController;

class PersonCrudController extends CrudController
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
        $this->crud->setModel('App\Models\Person');
        $this->crud->setRoute(config('backpack.base.route_prefix').'/person');
        $this->crud->setEntityNameStrings('person', 'persons');
    }

    protected function setupListOperation()
    {
        $this->crud->addColumns(['title', 'first_name', 'last_name', 'position', 'type', 'sort', 'status']);
    }

    protected function setupCreateOperation()
    {
        $this->crud->setValidation(StoreRequest::class);
        
        $this->crud->addField([
            'name' => 'title',
            'label' => 'Title',
            'type' => 'text',
            'placeholder' => 'Your title here',
        ]);
        $this->crud->addField([
            'name' => 'position',
            'label' => 'Position',
            'type' => 'text',
            'placeholder' => 'Your position here',
        ]);
        $this->crud->addField([
            'name' => 'slug',
            'label' => 'Slug (URL)',
            'type' => 'text',
            'hint' => 'Will be automatically generated from your title, if left empty.',
            // 'disabled' => 'disabled'
        ]);
        $this->crud->addField([
            'name' => 'first_name',
            'label' => 'First Name',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'last_name',
            'label' => 'Last Name',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'description',
            'label' => 'Description',
            'type' => 'textarea',
            'placeholder' => 'Description here',
        ]);
        $this->crud->addField([
            'name' => 'master',
            'label' => 'Master',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'doctorate',
            'label' => 'Doctorate',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'research',
            'label' => 'Reserch Area',
            'type' => 'textarea',
            'placeholder' => 'Reserch Area',
        ]);
        $this->crud->addField([
            'name' => 'email',
            'label' => 'E-mail',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'web',
            'label' => 'www',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'avesis',
            'label' => 'Avesis',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'research_gate',
            'label' => 'Research Gate',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'linkedin',
            'label' => 'LinkedIn',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'twitter',
            'label' => 'Twitter',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'instagram',
            'label' => 'Instagram',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'image',
            'label' => 'Image',
            'type' => 'browse',
        ]);
        $this->crud->addField([
            'name' => 'video',
            'label' => 'Youtube',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'sort',
            'label' => 'Sort',
            'type' => 'text',
        ]);
        $this->crud->addField([
            'name' => 'type',
            'label' => 'Type',
            'type' => 'enum',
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
