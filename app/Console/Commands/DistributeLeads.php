<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\LeadController; 

class DistributeLeads extends Command
{
    protected $signature = 'leads:distribute';
    protected $description = 'Assign unassigned leads to users using Round-Robin';

    public function handle()
{
    $this->info('Starting Round-Robin distribution...');

    // 1. Get all unassigned leads
    $leads = \App\Models\Lead::whereNull('assigned_user_id')->get();

    // 2. Get all users with the 'user' role
    $users = \App\Models\User::where('role', 'user')->get();

    if ($users->isEmpty()) {
        $this->error('No users found with the "user" role to assign leads to!');
        return;
    }

    if ($leads->isEmpty()) {
        $this->comment('No unassigned leads found.');
        return;
    }

    // Round-Robin 
    $userCount = $users->count();
    $assignedCount = 0;

    foreach ($leads as $index => $lead) {
        $user = $users[$index % $userCount]; 
        $lead->update(['assigned_user_id' => $user->id]);
        $assignedCount++;
    }

    $this->info("Successfully assigned $assignedCount leads across $userCount users!");
}
}