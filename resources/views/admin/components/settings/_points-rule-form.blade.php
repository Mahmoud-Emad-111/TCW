<div class="modal fade" id="pointRuleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Point Earning Rule</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="pointRuleForm" action="" method="POST">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="modal-body">
            <div class="form-group mb-3">
                <label>Display Text</label>
                <input type="text" name="display_text" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Action Type (Unique Key)</label>
                <input type="text" name="action_type" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Points</label>
                <input type="number" name="points" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>