@extends('layouts.app')

@section('content')

<!-- Fees Modal -->
<div class="modal fade" id="feesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Fees</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="feesForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Student Name</label>
                                <input type="text" class="form-control" id="studentName" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Recorded By</label>
                                <input type="text" class="form-control" id="recordedBy" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Breakdown -->
                    <div class="mb-3">
                        <label class="form-label">Fee Breakdown</label>
                        <div class="fee-breakdown" id="feeBreakdown">
                            <!-- Populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Discount Section -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Discount Type</label>
                                <select class="form-select" id="discountType">
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount ($)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Discount</label>
                                <input type="number" class="form-control" id="discount" min="0" step="0.01" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Discount Amount</label>
                                <input type="text" class="form-control" id="discountAmount" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Final Amount -->
                    <div class="mb-3">
                        <div class="final-amount">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Final Amount to Pay:</h5>
                                <h4 class="mb-0 text-success" id="finalAmount">$0.00</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" id="paymentDate" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" id="paymentMethod" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Card">Card</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Online">Online</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="originalAmount">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitFeesBtn">Submit Fees</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection