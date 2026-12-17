<?php

use Backpack\MenuCRUD\app\Models\MenuItem;

class SortOrderMenuTest extends TestCase
{
    public function test_root_and_child_menu_items_are_ordered_by_sort_order()
    {
        MenuItem::query()->delete();

        $rootB = MenuItem::create([
            'name' => 'B',
            'type' => 'page_link',
            'parent_id' => null,
            'sort_order' => 20,
        ]);

        $rootA = MenuItem::create([
            'name' => 'A',
            'type' => 'page_link',
            'parent_id' => null,
            'sort_order' => 10,
        ]);

        $childB = MenuItem::create([
            'name' => 'Child B',
            'type' => 'page_link',
            'parent_id' => $rootB->id,
            'sort_order' => 20,
        ]);

        $childA = MenuItem::create([
            'name' => 'Child A',
            'type' => 'page_link',
            'parent_id' => $rootB->id,
            'sort_order' => 10,
        ]);

        $this->assertSame(['A', 'B'], MenuItem::whereNull('parent_id')->ordered()->pluck('name')->all());
        $this->assertSame(['Child A', 'Child B'], MenuItem::where('parent_id', $rootB->id)->ordered()->pluck('name')->all());
    }
}
