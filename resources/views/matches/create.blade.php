@extends('layouts.app')
@section('content')
<h3>Create Match</h3>
<div class="card p-3 mb-3">
  <div><strong>Your Derby:</strong> #{{ $derby1->id }} — {{ $derby1->owner->name }} ({{ $derby1->weight }} kg)</div>
</div>

<form action="{{ route('matches.store') }}" method="POST" class="card p-3">
  @csrf
  <input type="hidden" name="derby1_id" value="{{ $derby1->id }}">
  <div class="mb-3">
    <label>Select opponent (same weight)</label>
    <select name="derby2_id" class="form-select" required>
      <option value="">-- choose --</option>
      @foreach($others as $o)
        <option value="{{ $o->id }}">#{{ $o->id }} — {{ $o->owner->name }} ({{ $o->weight }})</option>
      @endforeach
    </select>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label>Date</label>
      <input type="date" name="match_date" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label>Time</label>
      <input type="time" name="match_time" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label>Bet amount</label>
      <input type="number" step="0.01" name="bet_amount" class="form-control" required>
    </div>
  </div>
  <button class="btn btn-primary">Create Match</button>
</form>
@endsection
