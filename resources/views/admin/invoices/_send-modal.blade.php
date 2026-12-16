<div class="modal fade" id="sendBillModal" tabindex="-1" aria-labelledby="sendBillModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.invoices.send', $invoice) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="sendBillModalLabel">
                        <i class="fi fi-rr-paper-plane me-2"></i>Send Invoice Bill to Client
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3 py-2 px-3 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Invoice:</span>
                            <strong>{{ $invoice->invoice_number }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Client:</span>
                            <strong>{{ $invoice->client?->name ?? 'N/A' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Amount:</span>
                            <strong>{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Attachment:</span>
                            <span><i class="fi fi-rr-file-pdf text-danger me-1"></i>{{ $invoice->invoice_number }}.pdf</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="sendRecipientEmail" class="form-label">Client Email</label>
                        <input type="email"
                               class="form-control"
                               id="sendRecipientEmail"
                               name="recipient_email"
                               value="{{ old('recipient_email', $invoice->client?->email) }}"
                               placeholder="client@example.com">
                        <div class="form-text">Defaults to the client's saved email address.</div>
                    </div>

                    <div class="mb-3">
                        <label for="sendCcEmail" class="form-label">CC Email <span class="text-muted">(Optional)</span></label>
                        <input type="email"
                               class="form-control"
                               id="sendCcEmail"
                               name="cc_email"
                               value="{{ old('cc_email') }}"
                               placeholder="accounts@example.com">
                    </div>

                    <div class="mb-3">
                        <label for="sendCustomMessage" class="form-label">Custom Message <span class="text-muted">(Optional)</span></label>
                        <textarea class="form-control"
                                  id="sendCustomMessage"
                                  name="message"
                                  rows="3"
                                  placeholder="Please find attached the invoice bill for your review and payment.">{{ old('message') }}</textarea>
                    </div>

                    <div class="form-check">
                        <input type="hidden" name="send_email" value="0">
                        <input class="form-check-input" type="checkbox" value="1" id="sendEmailCheck" name="send_email" checked>
                        <label class="form-check-label" for="sendEmailCheck">
                            Email PDF bill to client (and mark draft invoice as Sent)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fi fi-rr-paper-plane me-1"></i> Send Invoice Bill
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
