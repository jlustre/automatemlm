<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Public - uses guest layout)
|--------------------------------------------------------------------------
|
| Routes for unauthenticated users using the guest layout
|
*/

// Main landing page
Route::get('/', function () {
    return view('welcome-new');
})->name('welcome');

// About and marketing pages (placeholder routes)
Route::get('/about', function () {
    return view('welcome-new'); // Temporary redirect to main page
})->name('about');

Route::get('/features', function () {
    return view('welcome-new'); // Temporary redirect to main page
})->name('features');

Route::get('/pricing', function () {
    return view('welcome-new'); // Temporary redirect to main page
})->name('pricing');

Route::get('/contact', function () {
    return view('welcome-new'); // Temporary redirect to main page
})->name('contact');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| These routes handle user authentication (login, register, etc.)
| They will use appropriate layouts based on auth state
|
*/

// Authentication routes will be added by Laravel Breeze/Jetstream
// Uncomment when you install authentication
// require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Protected - uses app layout)
|--------------------------------------------------------------------------
|
| Routes for authenticated users using the app layout
| All routes in this group require authentication
|
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Network Management
    Route::prefix('network')->name('network.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/tree', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('tree');
        
        Route::get('/invite', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('invite');
        
        Route::post('/invite', function () {
            // Handle invitation logic
            return redirect()->route('network.index')->with('success', 'Invitation sent successfully!');
        })->name('invite.store');
    });

    // Commission Management
    Route::prefix('commissions')->name('commissions.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/history', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('history');
        
        Route::get('/payouts', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('payouts');
    });

    // Sales Management
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/products', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('products');
        
        Route::get('/orders', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('orders');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/performance', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('performance');
        
        Route::get('/earnings', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('earnings');
    });

    // Training Center
    Route::prefix('training')->name('training.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/courses', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('courses');
        
        Route::get('/materials', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('materials');
    });

    // User Profile & Settings
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('index');
        
        Route::get('/edit', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('edit');
        
        Route::get('/security', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('security');
        
        Route::get('/notifications', function () {
            return view('dashboard.index'); // Temporary redirect to dashboard
        })->name('notifications');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected - uses admin layout)
|--------------------------------------------------------------------------
|
| Routes for administrators using the admin layout
| All routes require authentication + admin role
|
*/

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Alternative dashboard route
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard.alt');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('index');
        
        Route::get('/create', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('create');
        
        Route::get('/{id}', function ($id) {
            return view('admin.dashboard', compact('id')); // Temporary redirect to admin dashboard
        })->name('show');
        
        Route::get('/{id}/edit', function ($id) {
            return view('admin.dashboard', compact('id')); // Temporary redirect to admin dashboard
        })->name('edit');
        
        Route::get('/roles', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('roles');
    });

    // MLM System Management
    Route::prefix('mlm')->name('mlm.')->group(function () {
        Route::get('/plans', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('plans');
        
        Route::get('/network-tree', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('network_tree');
        
        Route::get('/bonuses', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('bonuses');
        
        Route::get('/commission-settings', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('commission_settings');
    });

    // Product Management
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('index');
        
        Route::get('/create', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('create');
        
        Route::get('/{id}', function ($id) {
            return view('admin.dashboard', compact('id')); // Temporary redirect to admin dashboard
        })->name('show');
        
        Route::get('/{id}/edit', function ($id) {
            return view('admin.dashboard', compact('id')); // Temporary redirect to admin dashboard
        })->name('edit');
        
        Route::get('/categories', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('categories');
    });

    // Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('index');
        
        Route::get('/{id}', function ($id) {
            return view('admin.dashboard', compact('id')); // Temporary redirect to admin dashboard
        })->name('show');
        
        Route::get('/pending', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('pending');
        
        Route::get('/completed', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('completed');
    });

    // Financial Reports
    Route::prefix('financial')->name('financial.')->group(function () {
        Route::get('/overview', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('overview');
        
        Route::get('/commissions', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('commissions');
        
        Route::get('/payouts', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('payouts');
        
        Route::get('/revenue', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('revenue');
    });

    // Communications
    Route::prefix('communications')->name('communications.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('index');
        
        Route::get('/announcements', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('announcements');
        
        Route::get('/notifications', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('notifications');
        
        Route::get('/email-templates', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('email_templates');
    });

    // System Management
    Route::prefix('system')->name('system.')->group(function () {
        Route::get('/settings', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('settings');
        
        Route::get('/logs', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('logs');
        
        Route::get('/backup', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('backup');
        
        Route::get('/maintenance', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('maintenance');
        
        Route::get('/cache', function () {
            return view('admin.dashboard'); // Temporary redirect to admin dashboard
        })->name('cache');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes (Optional)
|--------------------------------------------------------------------------
|
| API endpoints for AJAX requests and mobile apps
|
*/

Route::prefix('api')->middleware('auth:sanctum')->group(function () {
    // User API endpoints
    Route::get('/dashboard/stats', function () {
        return response()->json([
            'earnings' => '$12,450.00',
            'network_size' => 156,
            'monthly_sales' => '$3,280.00',
            'commission_rate' => '15%'
        ]);
    })->name('api.dashboard.stats');
    
    // Network API endpoints
    Route::get('/network/tree', function () {
        return response()->json([
            'nodes' => [],
            'connections' => []
        ]);
    })->name('api.network.tree');
    
    // Admin API endpoints
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/users/count', function () {
            return response()->json(['count' => 2847]);
        })->name('api.admin.users.count');
        
        Route::get('/system/status', function () {
            return response()->json([
                'database' => 'online',
                'payment_gateway' => 'online',
                'email_service' => 'degraded'
            ]);
        })->name('api.admin.system.status');
    });
});
