<!-- Modal -->
<div class="modal fade" id="verificationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    {{ __('s.verify your phone number') }}
                </h5>
            </div>
            <div class="modal-body">
                <form method="post" id="formSubmitVerfication">
                    <div class="row">
                        <div class="form-group">
                            <div class="col-12">
                                <label>{{ __('s.Enter Code') }}</label>
                                <input id="verification-code-input" type="text" class="form-control" name="verify" required>
                            </div>
                            <div class="col-12">
                                <br>
                                <button id="verification-code" type="submit" class="btn btn-main">{{ __('s.Verify') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="reloadPage"  type="button" class="btn btn-secondary" data-dismiss="modal">
                    {{ __('s.close') }}
                </button>
            </div>
        </div>
    </div>
</div>