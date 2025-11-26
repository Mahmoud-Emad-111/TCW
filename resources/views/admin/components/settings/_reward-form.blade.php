<div class="modal fade" id="rewardModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reward</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="rewardForm" action="" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="modal-body">
            <div class="form-group mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
             <div class="form-group mb-3">
                <label>Points Cost</label>
                <input type="number" name="points_cost" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Image (Optional)</label>
                <input type="file" name="image" class="form-control">
            </div>
             {{-- You can add more fields like description, type, etc. here --}}
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>