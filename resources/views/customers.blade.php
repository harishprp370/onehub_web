{{-- Customers Management --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid animate-fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Customers</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#bulkImportModal">
                <i class="fas fa-file-upload me-1"></i> Bulk Import
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#customerModal" onclick="openCreateCustomer()">
                <i class="fas fa-user-plus me-1"></i> New Customer
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first('error') ?? 'Validation error' }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3 dashboard-card">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="{{ route('customers') }}">
                @php $canViewAll = in_array('customers.view.all', $userPermissions) || (($user['role']['type'] ?? '') === 'mother'); @endphp
                @if($canViewAll)
                <div class="col-md-3">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select">
                        <option value="">All Companies</option>
                        @foreach($companies as $c)
                            <option value="{{ $c['id'] }}" @selected((string)$filters['company_id']===(string)$c['id'])>{{ $c['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-2">
                    <label class="form-label">Lead Source</label>
                    <select name="source" class="form-select">
                        @php $sources = ['', 'facebook','walk_in','website','referral','event','other']; @endphp
                        @foreach($sources as $s)
                            <option value="{{ $s }}" @selected($filters['source']===$s)>{{ $s ? \Illuminate\Support\Str::headline($s) : 'All' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @php $statuses = ['', 'new','contacted','qualified','converted','lost']; @endphp
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" @selected($filters['status']===$s)>{{ $s ? \Illuminate\Support\Str::headline($s) : 'All' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Name, phone, email..." value="{{ $filters['search'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Per page</label>
                    <select name="per_page" class="form-select">
                        @foreach([10,15,25,50,100] as $pp)
                            <option value="{{ $pp }}" @selected((int)$filters['per_page']===$pp)>{{ $pp }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('customers') }}" class="btn btn-outline-secondary">Reset</a>
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card dashboard-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Phone</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Location</th>
                            <th>Lead Source</th>
                            <th>Status</th>
                            <th>Requirements</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $cust)
                        <tr>
                            <td>{{ $cust['id'] }}</td>
                            <td>{{ $cust['phone'] }}</td>
                            <td>{{ $cust['name'] ?? '-' }}</td>
                            <td>{{ $cust['email'] ?? '-' }}</td>
                            <td>{{ ($cust['city'] ?? '-') }}, {{ ($cust['state'] ?? '-') }}</td>
                            <td><span class="badge bg-secondary">{{ $cust['lead_source'] ?? '-' }}</span></td>
                            <td>
                                @php $st = $cust['status'] ?? 'new'; @endphp
                                <span class="badge {{ match($st){'new'=>'bg-primary','contacted'=>'bg-info','qualified'=>'bg-success','converted'=>'bg-success','lost'=>'bg-danger', default=>'bg-secondary'} }}">
                                    {{ \Illuminate\Support\Str::headline($st) }}
                                </span>
                            </td>
                            <td>
                                @php $reqs = $cust['system_requirements'] ?? []; @endphp
                                @if(is_string($reqs)) @php $reqs = json_decode($reqs, true) ?: []; @endphp @endif
                                <button class="btn btn-sm btn-outline-primary" onclick='showRequirements(@json($reqs), @json($cust))'>
                                    <i class="fas fa-list me-1"></i> {{ count($reqs) }} item(s)
                                </button>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($cust['created_at'] ?? now())->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary" onclick='openEditCustomer(@json($cust))'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="post" action="/customers/{{ $cust['id'] }}" onsubmit="return confirm('Delete this customer?')" class="ms-1">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="10" class="text-center text-muted p-4">No customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center">
                <div class="text-muted">Total: {{ $pagination['total'] }}</div>
                <nav>
                    @php
                        $q = request()->query();
                        $cur = (int)($pagination['current_page'] ?? 1);
                        $last = (int)($pagination['last_page'] ?? 1);
                    @endphp
                    <ul class="pagination mb-0">
                        <li class="page-item {{ $cur<=1?'disabled':'' }}">
                            <a class="page-link" href="{{ $cur<=1 ? '#' : request()->fullUrlWithQuery(['page'=>$cur-1]) }}">&laquo;</a>
                        </li>
                        @for($i=max(1,$cur-2); $i<=min($last,$cur+2); $i++)
                            <li class="page-item {{ $i===$cur?'active':'' }}"><a class="page-link" href="{{ request()->fullUrlWithQuery(['page'=>$i]) }}">{{ $i }}</a></li>
                        @endfor
                        <li class="page-item {{ $cur>=$last?'disabled':'' }}">
                            <a class="page-link" href="{{ $cur>=$last ? '#' : request()->fullUrlWithQuery(['page'=>$cur+1]) }}">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Customer Modal -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="customerForm" method="post" action="/customers">
        @csrf
        <input type="hidden" name="_method" value="POST" id="customerFormMethod">
        <div class="modal-header">
          <h5 class="modal-title" id="customerModalTitle">New Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row g-3">
                @php $canAll = in_array('customers.create.all', $userPermissions) || (($user['role']['type'] ?? '') === 'mother'); @endphp
                <div class="col-md-3">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select" required>
                        @foreach($companies as $c)
                        <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Phone</label>
                    <input name="phone" class="form-control" required maxlength="15">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Name</label>
                    <input name="name" class="form-control" maxlength="255">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control" maxlength="255">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Address</label>
                    <input name="address" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">State</label>
                    <input name="state" class="form-control" maxlength="50">
                </div>
                <div class="col-md-2">
                    <label class="form-label">City</label>
                    <input name="city" class="form-control" maxlength="50">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Pincode</label>
                    <input name="pincode" class="form-control" maxlength="10">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Lead Source</label>
                    <select name="lead_source" class="form-select">
                        <option value="">-</option>
                        <option value="facebook">Facebook</option>
                        <option value="walk_in">Walk In</option>
                        <option value="website">Website</option>
                        <option value="referral">Referral</option>
                        <option value="event">Event</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-</option>
                        <option value="new">New</option>
                        <option value="contacted">Contacted</option>
                        <option value="qualified">Qualified</option>
                        <option value="converted">Converted</option>
                        <option value="lost">Lost</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">System Requirements</label>
                    <div id="req-list" class="border rounded p-2">
                        <!-- dynamic rows -->
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addReqRow()">
                        <i class="fas fa-plus me-1"></i> Add Requirement
                    </button>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-control"></textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-primary" type="submit">
            <i class="fas fa-save me-1"></i> Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Requirements Viewer Modal -->
<div class="modal fade" id="requirementsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">System Requirements</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="reqView" class="row g-2"></div>
      </div>
    </div>
  </div>
</div>

<!-- Bulk Import Modal -->
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="/customers/bulk-import" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Bulk Import Customers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Company</label>
            <select name="company_id" class="form-select" required>
                @foreach($companies as $c)
                <option value="{{ $c['id'] }}">{{ $c['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">File (Excel/CSV)</label>
            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
        </div>
        <div class="small text-muted">
            Must include at least "phone" column. Optional: name, email, address, state, city, pincode, lead_source, status, notes.
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" type="submit"><i class="fas fa-upload me-1"></i> Import</button>
      </div>
    </form>
  </div>
</div>

<style>
    .animate-fadeIn { animation: fadeIn .3s ease-in; }
    @keyframes fadeIn { from{opacity:0} to{opacity:1} }
    .dashboard-card { border-radius:8px; border:none; box-shadow:0 4px 6px rgba(0,0,0,.1); }
    #req-list .req-row { border:1px dashed #e0e0e0; border-radius:6px; padding:10px; margin-bottom:8px; }
</style>
@endsection

@section('scripts')
<script>
let reqIdx = 0;

function openCreateCustomer() {
    const form = document.getElementById('customerForm');
    form.reset();
    form.action = '/customers';
    document.getElementById('customerFormMethod').value = 'POST';
    document.getElementById('customerModalTitle').innerText = 'New Customer';
    document.getElementById('req-list').innerHTML = '';
    addReqRow();
}

function openEditCustomer(c) {
    const modal = new bootstrap.Modal(document.getElementById('customerModal'));
    const form = document.getElementById('customerForm');
    form.action = '/customers/' + c.id;
    document.getElementById('customerFormMethod').value = 'PUT';
    document.getElementById('customerModalTitle').innerText = 'Edit Customer #' + c.id;

    // Fill fields
    setVal('company_id', c.company_id);
    setVal('phone', c.phone);
    setVal('name', c.name);
    setVal('email', c.email);
    setVal('address', c.address);
    setVal('state', c.state);
    setVal('city', c.city);
    setVal('pincode', c.pincode);
    setVal('lead_source', c.lead_source);
    setVal('status', c.status);
    setVal('notes', c.notes);

    // Requirements
    const list = document.getElementById('req-list');
    list.innerHTML = '';
    let reqs = c.system_requirements || [];
    if (typeof reqs === 'string') {
        try { reqs = JSON.parse(reqs) || []; } catch (e) { reqs = []; }
    }
    if (!Array.isArray(reqs) || reqs.length === 0) reqs = [{type:'', size:'', details:''}];
    reqs.forEach(r => addReqRow(r.type, r.size, r.details));

    modal.show();
}

function setVal(name, val) {
    const el = document.querySelector(`[name="${name}"]`);
    if (el) el.value = val ?? '';
}

function addReqRow(type='', size='', details='') {
    const i = reqIdx++;
    const row = document.createElement('div');
    row.className = 'req-row';
    row.innerHTML = `
      <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="system_requirements[${i}][type]" class="form-select">
                <option value="">-</option>
                <option value="on_grid" ${type==='on_grid'?'selected':''}>On Grid</option>
                <option value="off_grid" ${type==='off_grid'?'selected':''}>Off Grid</option>
                <option value="hybrid" ${type==='hybrid'?'selected':''}>Hybrid</option>
                <option value="solar_pump" ${type==='solar_pump'?'selected':''}>Solar Pump</option>
                <option value="other" ${type==='other'?'selected':''}>Other</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Size</label>
            <input class="form-control" name="system_requirements[${i}][size]" value="${size || ''}" placeholder="e.g., 5KW">
        </div>
        <div class="col-md-6">
            <label class="form-label">Details</label>
            <input class="form-control" name="system_requirements[${i}][details]" value="${details || ''}">
        </div>
        <div class="col-md-1 text-end">
            <button class="btn btn-outline-danger" type="button" onclick="this.closest('.req-row').remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
      </div>`;
    document.getElementById('req-list').appendChild(row);
}

function showRequirements(reqs, cust) {
    const modal = new bootstrap.Modal(document.getElementById('requirementsModal'));
    if (typeof reqs === 'string') {
        try { reqs = JSON.parse(reqs) || []; } catch (e) { reqs = []; }
    }
    const wrap = document.getElementById('reqView');
    wrap.innerHTML = '';
    if (!Array.isArray(reqs) || reqs.length === 0) {
        wrap.innerHTML = '<div class="text-muted">No requirements.</div>';
    } else {
        reqs.forEach((r, idx) => {
            const card = document.createElement('div');
            card.className = 'col-12';
            card.innerHTML = `
                <div class="border rounded p-2">
                    <div class="d-flex justify-content-between">
                        <strong>#${idx+1} ${toLabel(r.type || '-')}</strong>
                        <span class="badge bg-secondary">${r.size || '-'}</span>
                    </div>
                    <div class="text-muted mt-1">${r.details || '-'}</div>
                </div>`;
            wrap.appendChild(card);
        });
    }
    modal.show();
}
function toLabel(s){ if(!s) return '-'; return s.replace(/_/g,' ').replace(/\b\w/g, c=>c.toUpperCase()); }
</script>
@endsection
