@if (Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
@endif

@if (Session::has('error'))
    <div class="alert alert-error">
        {{ Session::get('error') }}
    </div>
@endif


               <style>
                    .alert {
    padding: 15px 20px;
    margin-bottom: 15px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 500;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    animation: fadeIn 0.3s ease-in-out;
}

/* Success Alert */
.alert-success {
    background-color: #e6f9f0;
    color: #0f5132;
    border-left: 5px solid #198754;
}

/* Error Alert */
.alert-error {
    background-color: #fdecea;
    color: #842029;
    border-left: 5px solid #dc3545;
}

/* Fade animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

               </style>