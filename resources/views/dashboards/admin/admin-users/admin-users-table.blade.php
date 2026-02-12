<div class="table-responsive">
    <table class="table table-borderless table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">User</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Registered</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-md bg-light-subtle me-3">
                                @if($user->avatar)
                                    <img class="avatar-img" src="{{ $user->avatar }}" alt="{{ $user->email }}">
                                @else
                                    <span class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                                        {{ strtoupper(substr($user->first_name ?? $user->email, 0, 1)) }}
                                    </span>
                                @endif
                            </div>
                            <div>
                                <div class="fw-bold">{{ $user->first_name }} {{ $user->last_name }}</div>
                                <div class="small text-body-secondary text-nowrap">
                                    <span>{{ $user->user_type ?? 'User' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->user_type === 'admin' ? 'text-bg-danger' : ($user->user_type === 'hr' ? 'text-bg-warning' : 'text-bg-success') }}">
                            {{ ucfirst($user->user_type ?? 'User') }}
                        </span>
                    </td>
                    <td>
                        <div class="small text-body-secondary">Last login</div>
                        <div class="fw-semibold">{{ $user->created_at ? $user->created_at->diffForHumans() : 'N/A' }}</div>
                    </td>
                    <td class="text-end">
                        <!-- SPA Edit Button -->
                        <button class="btn btn-sm btn-primary text-white edit-user-btn" data-id="{{ $user->id }}" data-coreui-toggle="tooltip" title="Edit">
                            <i class="cil-pencil"></i>
                        </button>
                        <!-- SPA Delete Button -->
                        <button class="btn btn-sm btn-danger text-white delete-user-btn" data-id="{{ $user->id }}" data-coreui-toggle="tooltip" title="Delete">
                            <i class="cil-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
