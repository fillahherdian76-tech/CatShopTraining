@extends('layouts.app')

@section('title')
Hapus Category | Catshop Admin
@endsection

@section('content')
<h3>Hapus Categories</h3>
<div class="form-login">
  <h4>Ingin Menghapus Data ?</h4>
  <form action="{{ route('category.destroy', $category->id_categories) }}" method="post">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-simpan"
      style="display: block; width: 40%; margin: 20px auto; text-align: center; box-sizing: border-box;">
      Ya, hapus
    </button>
  </form>
  <a href="{{ route('category.index') }}"
    class="btn btn-simpan"
    style="display: block; width: 40%; margin: 20px auto; text-align: center; text-decoration: none; box-sizing: border-box;">
    No
  </a>
</div>
@endsection
