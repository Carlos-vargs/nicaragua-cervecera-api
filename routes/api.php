    <?php

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Auth\RegisterController;
    use App\Http\Controllers\Auth\LoginController;
    use App\Http\Controllers\Auth\RolePermissionController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\ProductController;
    use App\Http\Controllers\TableController;
    use App\Http\Controllers\OrderController;
    use App\Http\Controllers\InvoiceController;
    use App\Http\Controllers\UploadController;
    use App\Http\Controllers\VariantController;

    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        // Endpoint para obtener la información del usuario autenticado
        Route::get('/me', [UserController::class, 'me']);

        // Endpoints for roles and permissions
        Route::post('/roles', [RolePermissionController::class, 'createRole']);
        Route::get('/roles', [RolePermissionController::class, 'availableRoles']);
        Route::post('/permissions', [RolePermissionController::class, 'createPermission']);
        Route::get('/permissions', [RolePermissionController::class, 'availablePermissions']);
        Route::post('/assign-role', [RolePermissionController::class, 'assignRoleToUser']);
        Route::post('/assign-permission', [RolePermissionController::class, 'assignPermissionToRole']);
        Route::post('/assign-permission-user', [RolePermissionController::class, 'assignPermissionToUser']);
        Route::post('/remove-role', [RolePermissionController::class, 'removeRoleFromUser']);
        Route::post('/remove-permission', [RolePermissionController::class, 'removePermissionFromRole']);
        Route::post('/remove-permission-user', [RolePermissionController::class, 'removePermissionFromUser']);

        // Endpoints for user management
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        Route::put('/users/{user}/restore', [UserController::class, 'restore']);

        // Endpoints for product management
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{product}', [ProductController::class, 'show']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        // Endpoints for table management
        Route::get('/tables', [TableController::class, 'index']);
        Route::get('/tables/{table}', [TableController::class, 'show']);
        Route::post('/tables', [TableController::class, 'store']);
        Route::put('/tables/{table}', [TableController::class, 'update']);
        Route::delete('/tables/{table}', [TableController::class, 'destroy']);

        // Endpoints for order management
        Route::get('/orders', [OrderController::class, 'index']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::put('/orders/{order}', [OrderController::class, 'update']);
        Route::delete('/orders/{order}', [OrderController::class, 'destroy']);

        // Endpoints for invoice management
        Route::get('/invoices', [InvoiceController::class, 'index']);
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
        Route::post('/invoices', [InvoiceController::class, 'store']);
        Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
        Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy']);

        // Endpoints for variant management
        Route::get('/variants', [VariantController::class, 'index']);
        Route::get('/variants/{variant}', [VariantController::class, 'show']);
        Route::post('/variants', [VariantController::class, 'store']);
        Route::put('/variants/{variant}', [VariantController::class, 'update']);
        Route::delete('/variants/{variant}', [VariantController::class, 'destroy']);

        // Endpoints for upload management
        Route::get('/uploads', [UploadController::class, 'index']);
        Route::get('/uploads/{upload}', [UploadController::class, 'show']);
        Route::post('/uploads', [UploadController::class, 'store']);
        Route::delete('/uploads/{upload}', [UploadController::class, 'destroy']);
    });
