@extends('admin.sidebar')

@section('adminContent')

    <main class="content" id="mainContent">
        
        <section class="panel active" id="section-dashboard" data-panel="dashboard">

            <article class="card table-card" style="direction: ltr; text-align: left; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden;">
                
                <div class="card-header card-header--row" style="padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9;">
                    <div>
                        <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0; font-family: system-ui, -apple-system, sans-serif;">User Directory</h2>
                        <p style="font-size: 13px; color: #64748b; margin: 4px 0 0 0; font-family: system-ui, -apple-system, sans-serif;">Manage security profiles, system roles, and Jetstream active browser sessions.</p>
                    </div>
                    
                    <div class="bg-white border border-slate-200" style="font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02); min-width: 190px; width: max-content; padding: 12px 14px; text-align: left; border-bottom: 2.5px solid #0284c7; box-sizing: border-box;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 14px; width: 100%;">
                            <span style="font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap; margin: 0;">
                                Total Registered Users
                            </span>
                            <span style="font-size: 10px; font-weight: 700; color: #16a34a; background: #f0fdf4; border: 1px solid #dcfce7; padding: 1.5px 6px; border-radius: 4px; white-space: nowrap; line-height: 1;">
                                +{{ $newUsersThisMonth ?? 43 }} new
                            </span>
                        </div>

                        <div style="margin-top: 6px; display: flex; align-items: center; gap: 8px; width: 100%;">
                            <svg style="width: 16px; height: 16px; color: #0284c7; shrink: 0; display: block;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path>
                            </svg>
                            <span style="font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1; display: block; padding: 0; margin: 0;">
                                {{ $totalUsers ?? 43 }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="table-scroll" style="overflow-x: auto; width: 100%;">
                    <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-family: system-ui, -apple-system, sans-serif; white-space: nowrap;">
                        <thead>
                            <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px;">
                                <th style="padding: 14px 24px;">System ID</th>
                                <th style="padding: 14px 24px;">User Profile</th>
                                <th style="padding: 14px 24px;">Security Role</th>
                                <th style="padding: 14px 24px;">Registration Date</th>
                                <th style="padding: 14px 24px;">Account Status</th>
                                <th style="padding: 14px 24px; text-align: right;">System Controls</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 14px; color: #334155;">
                            @foreach ($users as $user)
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;">
                                    <td style="padding: 16px 24px; font-weight: 600; color: #64748b;">#{{ $user->id }}</td>
                                    
                                    <td style="padding: 16px 24px;">
                                        <div style="font-weight: 600; color: #0f172a; font-size: 14.5px;">{{ $user->name }}</div>
                                        <div style="font-size: 12.5px; color: #94a3b8; margin-top: 2px; text-transform: lowercase;">{{ $user->email }}</div>
                                    </td>
                                    
                                    <td style="padding: 16px 24px;">
                                        <span style="font-weight: 600; color: #334155; background-color: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 12px; text-transform: capitalize; border: 1px solid #e2e8f0;">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    
                                    <td style="padding: 16px 24px; color: #64748b;">{{ $user->created_at->format('d M Y') }}</td>
                                    
                                    <td style="padding: 16px 24px;">
                                        @if ($user->email_verified_at)
                                            <span style="display: inline-flex; align-items: center; gap: 6px; color: #166534; background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #16a34a;"></span>
                                                Verified
                                            </span> 
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 6px; color: #991b1b; background-color: #fef2f2; border: 1px solid #fee2e2; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #dc2626;"></span>
                                                Unverified
                                            </span>
                                        @endif
                                    </td>

                                    <td style="padding: 16px 24px; text-align: right;">
                                        <div style="display: inline-flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                            <a href="{{ route('admin.users.edit', $user->id) }}" style="color: #0A65FF; background: #f0f6ff; border: 1px solid #dbeafe; padding: 6px 12px; font-weight: 600; font-size: 12.5px; border-radius: 8px; text-decoration: none; cursor: pointer;">
                                                Edit
                                            </a>
                                            <a href="{{ route('admin.users.delete', $user->id) }}" style="color: #bc2828; background: #fff5f5; border: 1px solid #fecdcd; padding: 6px 12px; font-weight: 600; font-size: 12.5px; border-radius: 8px; text-decoration: none; cursor: pointer;">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

               @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator && $users->hasPages())
    <div style="padding: 16px 24px; background: #ffffff; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; font-family: 'Inter', system-ui, sans-serif;">
        
        <div style="font-size: 13px; color: #64748b; font-weight: 500;">
            Showing <span style="font-weight: 600; color: #0f172a;">{{ $users->firstItem() }}</span> to 
            <span style="font-weight: 600; color: #0f172a;">{{ $users->lastItem() }}</span> of 
            <span style="font-weight: 600; color: #0f172a;">{{ $users->total() }}</span> users
        </div>

        <div style="display: inline-flex; gap: 6px; align-items: center;">
            
            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <span style="color: #94a3b8; background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 12px; font-weight: 600; font-size: 13px; border-radius: 8px; cursor: not-allowed; user-select: none;">
                    Previous
                </span>
            @else
                <a href="{{ $users->previousPageUrl() }}" style="color: #334155; background: #ffffff; border: 1px solid #e2e8f0; padding: 6px 12px; font-weight: 600; font-size: 13px; border-radius: 8px; text-decoration: none; transition: all 0.2s; cursor: pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                    Previous
                </a>
            @endif

            {{-- Page Numbers (Gives a premium neat numerical slider view) --}}
            <div style="display: inline-flex; gap: 4px; padding: 0 4px;">
                @foreach ($users->getUrlRange(max(1, $users->currentPage() - 1), min($users->lastPage(), $users->currentPage() + 1)) as $page => $url)
                    @if ($page == $users->currentPage())
                        <span style="color: #ffffff; background: #0A65FF; border: 1px solid #0A65FF; width: 32px; hieght: 32px; line-height: 32px; text-align: center; font-weight: 600; font-size: 13px; border-radius: 8px; user-select: none; display: inline-block;">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" style="color: #334155; background: #ffffff; border: 1px solid #e2e8f0; width: 32px; height: 32px; line-height: 32px; text-align: center; font-weight: 600; font-size: 13px; border-radius: 8px; text-decoration: none; transition: all 0.2s; display: inline-block;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#ffffff'">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            </div>

            {{-- Next Page Link --}}
            @if ($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" style="color: #334155; background: #ffffff; border: 1px solid #e2e8f0; padding: 6px 12px; font-weight: 600; font-size: 13px; border-radius: 8px; text-decoration: none; transition: all 0.2s; cursor: pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                    Next
                </a>
            @else
                <span style="color: #94a3b8; background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 12px; font-weight: 600; font-size: 13px; border-radius: 8px; cursor: not-allowed; user-select: none;">
                    Next
                </span>
            @endif

        </div>
    </div>
@endif
        </section>
    </main>

@endsection