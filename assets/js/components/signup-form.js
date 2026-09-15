function FormSignup({action,method,fields}){
     return(
        <>
           <form action={action} method={method} id="signup-form">

                <SubmitButton name="Create Account" onSubmit={loginForm} fname="login" type="submit" classs="btn-primary" />                
            </form>
        </>
    );
}