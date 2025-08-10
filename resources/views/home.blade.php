@extends('layouts.app')

@section('content')
<div class="text-center" style="min-height:60vh; display:flex; align-items:center; justify-content:center; flex-direction:column; background-image:url('/images/derby-bg.jpg'); background-size:cover; background-position:center;">
  <div class="bg-dark bg-opacity-75 p-4 rounded">
    <h1 class="text-white">Welcome to Derby Manager</h1>
    <p class="text-light">Register your derby quickly</p>
    <button id="openRegister" class="btn btn-warning">Register Derby</button>
  </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="registerForm" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Register Derby</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div id="alertBox"></div>
        <div class="mb-3">
          <label>Owner name</label>
          <input name="owner_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Weight (kg)</label>
          <input name="weight" type="number" step="0.01" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Tag (optional)</label>
          <input name="tag" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Register</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <h5>Successfully registered</h5>
        <button class="btn btn-success mt-2" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', ()=> {
  const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
  const successModal = new bootstrap.Modal(document.getElementById('successModal'));
  document.getElementById('openRegister').addEventListener('click', ()=> registerModal.show());

  document.getElementById('registerForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);
    try {
      const res = await axios.post("{{ route('derbies.store') }}", Object.fromEntries(data));
      if(res.data.status === 'success'){
        registerModal.hide();
        successModal.show();
        form.reset();
      }
    } catch (err) {
      let msg = 'Validation error';
      if(err.response && err.response.data && err.response.data.errors){
        msg = Object.values(err.response.data.errors).flat().join('<br>');
      }
      document.getElementById('alertBox').innerHTML = `<div class="alert alert-danger">${msg}</div>`;
    }
  });
});
</script>
@endpush
