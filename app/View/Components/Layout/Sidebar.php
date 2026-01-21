<?php

namespace App\View\Components\Layout;

use App\Models\User;
use App\Models\Module;
use App\Models\Category;
use Illuminate\View\Component;
use App\Models\ApplicationForm;
use App\Models\ApprovalProcess;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $user = User::find(Auth::user()->id);
        $module_object = new Module();
        $applications = ApplicationForm::where('created_by', auth()->id())->get();
        $HiddenCategories = [];
        $hasStoredApplications = $applications->isNotEmpty();
        $hasDeclarations = $applications->contains(function ($application) {
            return !is_null($application->declaration);
        });

        foreach ($applications as $application) {
            $approvalProcess = ApprovalProcess::where('application_id', $application->id)->where('created_by', auth()->id())->where('approval_status', 1)->where('order_number', 1)->first();

            if (!$approvalProcess) {
                $category = Category::where('name', 'Application')->first();
                if ($category) {
                    $HiddenCategories[] = $category->id;
                }
            }
        }

        $categories = Category::all();
        $userRole = $user->roles->toArray();
        $roles = Role::pluck('name', 'name')->all();
        $collection = [];

        if ($userRole) {
            $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
                ->where("role_has_permissions.role_id", $userRole[0]['id'])
                ->get();

            foreach ($rolePermissions as $role_per) {
                $per_name = explode('-', $role_per->name);
                if (!in_array($per_name[0], $collection)) {
                    $collection[] = $per_name[0];
                }
            }
        }

        return view('components.layout.sidebar', compact(
            'collection', 
            'categories', 
            'module_object', 
            'HiddenCategories', 
            'hasStoredApplications', 
            'hasDeclarations','userRole'
        ));
    }
}
