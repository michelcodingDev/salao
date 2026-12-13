<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vídeos - Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafc; margin: 0; padding: 0; color: #334155; }
        .container { max-width: 1000px; margin: 0 auto; padding: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        h1 { font-size: 1.5rem; font-weight: 700; margin: 0; color: #1e293b; }
        .subtitle { font-size: 0.875rem; color: #64748b; margin-top: 4px; }
        .btn-primary { background: #f59e0b; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary:hover { background: #d97706; }
        .table-wrapper { background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; background: #f8fafc; }
        td { font-size: 0.875rem; color: #334155; }
        tr:hover { background: #f8fafc; }
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
        .badge-youtube { background: #fef3c7; color: #92400e; }
        .badge-vimeo { background: #dbeafe; color: #1e40af; }
        .badge-self { background: #d1fae5; color: #065f46; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .sortable { cursor: pointer; display: inline-flex; align-items: center; gap: 4px; user-select: none; }
        .sortable:hover { color: #0f172a; }
        .sort-arrow { font-size: 0.625rem; opacity: 0.5; transition: opacity 0.2s, color 0.2s; }
        .sort-arrow.asc { opacity: 1; color: #f59e0b; }
        .sort-arrow.desc { opacity: 1; color: #f59e0b; transform: rotate(180deg); }
        th { user-select: none; }
        th[data-col] { position: relative; }
        th[data-col]::after { content: ''; position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent; border-bottom: 5px solid transparent; transition: all 0.2s; }
        th[data-col].sorted-asc::after { border-bottom-color: #f59e0b; border-bottom-width: 6px; border-left-width: 4px; border-right-width: 4px; }
        th[data-col].sorted-desc::after { border-top-color: #f59e0b; border-top-width: 6px; border-bottom: none; }
        .actions { display: flex; gap: 6px; }
        .btn-edit, .btn-delete { padding: 6px 10px; font-size: 0.875rem; border-radius: 4px; text-decoration: none; font-weight: 500; }
        .btn-edit { background: #f3f4f6; color: #374151; }
        .btn-edit:hover { background: #e5e7eb; }
        .btn-delete { color: #dc2626; }
        .btn-delete:hover { color: #b91c1c; }
        .empty-state { padding: 48px 24px; text-align: center; color: #64748b; }
        .empty-state p { margin: 0 0 16px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Vídeos</h1>
                <p class="subtitle">Gerencie os vídeos do site</p>
            </div>
            <a href="/admin/videos/create" class="btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Novo Vídeo
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="sortable" data-col="id" onclick="sortTable('id')">
                            ID <span class="sort-arrow {{ $sort === 'id' && $direction === 'asc' ? 'asc' : '' }}{{ $sort === 'id' && $direction === 'desc' ? 'desc' : '' }}">▾</span>
                        </th>
                        <th class="sortable" data-col="title" onclick="sortTable('title')">
                            Título <span class="sort-arrow {{ $sort === 'title' && $direction === 'asc' ? 'asc' : '' }}{{ $sort === 'title' && $direction === 'desc' ? 'desc' : '' }}">▾</span>
                        </th>
                        <th class="sortable" data-col="type" onclick="sortTable('type')">
                            Tipo <span class="sort-arrow {{ $sort === 'type' && $direction === 'asc' ? 'asc' : '' }}{{ $sort === 'type' && $direction === 'desc' ? 'desc' : '' }}">▾</span>
                        </th>
                        <th class="sortable" data-col="sort_order" onclick="sortTable('sort_order')">
                            Ordem <span class="sort-arrow {{ $sort === 'sort_order' && $direction === 'asc' ? 'asc' : '' }}{{ $sort === 'sort_order' && $direction === 'desc' ? 'desc' : '' }}">▾</span>
                        </th>
                        <th class="sortable" data-col="is_active" onclick="sortTable('is_active')">
                            Ativo <span class="sort-arrow {{ $sort === 'is_active' && $direction === 'asc' ? 'asc' : '' }}{{ $sort === 'is_active' && $direction === 'desc' ? 'desc' : '' }}">▾</span>
                        </th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($videos as $video)
                    <tr>
                        <td>{{ $video->id }}</td>
                        <td>{{ $video->title }}</td>
                        <td>
                            <span class="badge badge-{{ $video->type }}">
                                {{ ucfirst($video->type) }}
                            </span>
                        </td>
                        <td>{{ $video->sort_order }}</td>
                        <td>
                            <span class="badge badge-{{ $video->is_active ? 'active' : 'inactive' }}">
                                {{ $video->is_active ? 'Sim' : 'Não' }}
                            </span>
                        </td>
                        <td class="actions">
                            <a href="/admin/videos/{{ $video->id }}/edit" class="btn-edit">Editar</a>
                            <form action="/admin/videos/{{ $video->id }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir este vídeo?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

<script>
        // Atualiza indicadores visuais de ordenação
        document.addEventListener('DOMContentLoaded', function() {
            const currentSort = '{{ $sort ?? '' }}';
            const currentDirection = '{{ $direction ?? 'asc' }}';
            
            // Marca a coluna ordenada
            if (currentSort) {
                const sortedTh = document.querySelector('th[data-col="' + '{{ $sort }}' + '"]');
                if (sortedTh) {
                    sortedTh.classList.add('sorted-' + '{{ $direction }}');
                }
            }
        });

        function sortTable(column) {
            const currentSort = '{{ $sort ?? '' }}';
            const currentDirection = '{{ $direction ?? 'asc' }}';

            let newDirection = 'asc';
            if (currentSort === column && '{{ $direction }}' === 'asc') {
                newDirection = 'desc';
            }

            window.location.href = '/admin/videos?sort=' + column + '&direction=' + newDirection;
        }
    </script>
</body>
</html>