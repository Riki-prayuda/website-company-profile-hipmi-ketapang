<form action="{{ url($url, $id) }}" method="post" style="display:inline"
    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
    @csrf
    @method('delete')
    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i>
    </button>
</form>
