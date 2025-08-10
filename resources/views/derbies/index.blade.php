@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>List of Derbies</h3>
  <div>
    <select id="weightFilter" class="form-select">
      <option value="">All weights</option>
      <option value="lt1">Less than 1kg</option>
      <option value="1to15">1.00 - 1.50 kg</option>
      <option value="gt15">Greater than 1.5kg</option>
    </select>
  </div>
</div>

<div id="listContainer">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Owner</th><th>Weight</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($derbies as $d)
      <tr>
        <td>{{ $d->id }}</td>
        <td><a href="{{ route('derbies.show',$d->id) }}">{{ $d->owner->name }}</a></td>
        <td>{{ $d->weight }}</td>
        <td>
          <a href="{{ route('matches.create') }}?derby1_id={{ $d->id }}" class="btn btn-sm btn-outline-primary">Match</a>
          <button class="btn btn-sm btn-outline-success addForOwner" data-owner-id="{{ $d->owner->id }}">Add Derby to Owner</button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="modal fade" id="addOwnerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="addOwnerForm" method="POST" class="modal-content">
      @csrf
      <div class="modal-header"><h5 class="modal-title">Add Derby to Owner</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="owner_id" id="owner_id">
        <div class="mb-3">
          <label>Weight</label>
          <input name="weight" type="number" step="0.01" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary" type="submit">Add</button></div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', ()=> {
  const addModal = new bootstrap.Modal(document.getElementById('addOwnerModal'));
  document.querySelectorAll('.addForOwner').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      document.getElementById('owner_id').value = btn.dataset.ownerId;
      addModal.show();
    });
  });

  document.getElementById('addOwnerForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const ownerId = document.getElementById('owner_id').value;
    const data = new FormData(e.target);
    try {
      await axios.post(`/owners/${ownerId}/derbies`, Object.fromEntries(data));
      location.reload();
    } catch (err) {
      alert('Failed to add derby');
    }
  });

  document.getElementById('weightFilter').addEventListener('change', function(){
    const val = this.value;
    let min=null,max=null;
    if(val === 'lt1'){ max=1; }
    if(val === '1to15'){ min=1; max=1.5; }
    if(val === 'gt15'){ min=1.5; }
    const url = new URL(location.href);
    url.searchParams.delete('min_weight'); url.searchParams.delete('max_weight');
    if(min !== null) url.searchParams.set('min_weight', min);
    if(max !== null) url.searchParams.set('max_weight', max);
    location.href = url.toString();
  });
});
</script>
@endpush
