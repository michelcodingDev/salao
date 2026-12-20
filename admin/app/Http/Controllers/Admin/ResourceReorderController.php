<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResourceReorderController extends Controller
{
    /**
     * Persist the visual order of a resource list (drag & drop).
     *
     * The submitted ids keep the relative slots they already occupied in
     * the global sort_order sequence; only their relative order changes.
     */
    public function __invoke(Request $request, string $resource): JsonResponse
    {
        $config = config('tyro-dashboard.resources.'.$resource);

        abort_if(! is_array($config), 404);

        $modelClass = $config['model'] ?? null;

        abort_if(! $modelClass || ! class_exists($modelClass), 404);

        $model = new $modelClass;

        abort_if(! Schema::hasColumn($model->getTable(), 'sort_order'), 422, 'Este recurso não possui ordenação.');

        $userRoles = $request->user()?->tyroRoleSlugs() ?? [];
        $roles = $config['roles'] ?? [];
        $canWrite = ! empty($roles)
            ? (bool) array_intersect($roles, $userRoles) || in_array('*', $userRoles, true)
            : (bool) array_intersect(config('tyro-dashboard.admin_roles', ['admin', 'super-admin']), $userRoles);

        abort_if(! $canWrite, 403, 'Você não tem permissão para reordenar este recurso.');

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'min:1', 'distinct'],
        ]);

        $submitted = array_values(array_unique(array_map('intval', $validated['ids'])));

        DB::transaction(function () use ($modelClass, $submitted) {
            $allIds = $modelClass::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $submitted = array_values(array_intersect($submitted, $allIds));
            $submittedSet = array_flip($submitted);
            $pointer = 0;
            $ordered = [];

            foreach ($allIds as $id) {
                $ordered[] = isset($submittedSet[$id]) ? $submitted[$pointer++] : $id;
            }

            foreach ($ordered as $index => $id) {
                $item = $modelClass::query()->find($id);

                if ($item && (int) $item->sort_order !== $index + 1) {
                    $item->sort_order = $index + 1;
                    $item->save();
                }
            }
        });

        return response()->json(['ok' => true, 'message' => 'Ordem atualizada.']);
    }
}
