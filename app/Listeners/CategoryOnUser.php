<?php

namespace App\Listeners;

use App\Events\UserCreateEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Category;

class CategoryOnUser
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\UserCreateEvent  $event
     * @return void
     */
    public function handle(UserCreateEvent $event)
    {
        // creating default categories for newly created user
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Education',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'EMI',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Entertainment',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Hospital',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Jewellery',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Light Bill',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Maintenance',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Medical',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Miscellaneous',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Recharge',
            'is_active' => 1,
            'is_delete' => 0
        ]);
        Category::create([
            'user_id' => $event->user->id,
            'name' => 'Travelling',
            'is_active' => 1,
            'is_delete' => 0
        ]);
    }
}
