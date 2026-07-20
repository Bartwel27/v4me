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
                <RememberMe forgetLink="#" />
                <SubmitButton name="Log In" onSubmit={loginForm} fname="login" type="submit" classs="btn-primary" />                
            </form>
        </>
    );
}