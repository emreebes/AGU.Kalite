<?php

namespace App\Http\Controllers\Admin;

use Backpack\MenuCRUD\app\Http\Controllers\Admin\MenuItemCrudController as BackpackMenuItemCrudController;
use Prologue\Alerts\Facades\Alert;

class MenuItemCrudController extends BackpackMenuItemCrudController
{
    public function setup()
    {
        parent::setup();

        $this->crud->addColumn([
            'name' => 'sort_order',
            'label' => 'Sıra',
            'type' => 'number',
        ]);

        $this->crud->addField([
            'name' => 'sort_order',
            'label' => 'Sıra',
            'type' => 'number',
            'attributes' => ['min' => 1],
        ]);
    }

    public function setupDeleteOperation()
    {
        // Parent setup'ı çalıştır
        if (method_exists(parent::class, 'setupDeleteOperation')) {
            parent::setupDeleteOperation();
        }
    }

    public function destroy($id)
    {
        $menuItem = \Backpack\MenuCRUD\app\Models\MenuItem::findOrFail($id);
        
        // Eğer children varsa, silmeyi engelle
        if ($menuItem->children()->count() > 0) {
            $message = 'Bu menu ogesinin alt ogeleri var. Once alt ogeleri silin.';

            if (request()->ajax()) {
                return response()->json(['message' => $message], 422);
            }

            Alert::error($message)->flash();
            return redirect()->back();
        }
        
        return parent::destroy($id);
    }
}
