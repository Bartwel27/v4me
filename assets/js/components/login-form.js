function Form({action,method,fields}){

    function loginForm(e) {
        e.preventDefault();
        e.target.querySelector('.btn-primary').textContent = 'Logging in…';
        // location.href=action
    }

    return(
        <>
           <form action={action} method={method} id="login-form">
                <Field type="Email" placeholder="you@email.com" isPass={false} />
                <Field type="Password" placeholder="••••••••" isPass={true}  />
                <RememberMe forgetLink="forgot_password.php" />
                {/* https://wa.me/260972059446?text=Hello! i forgot my password for the ZWIA Platform account, kindly assist me to reset so that i can have access to my account. Thank you! */}
                <SubmitButton name="Log In" onSubmit={loginForm} fname="login" type="submit" classs="btn-primary" />                
            </form>
        </>
    );
}