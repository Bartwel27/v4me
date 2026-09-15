function PageType({type}){
    return(
        <>
            {(type === "login") && (type !== "signin") ? (
                <>
                    <div className="eyebrow">Welcome back</div>
                    <h1>Log in to <em>vote</em></h1>
                    <div className="sub">Sign in to see and vote for your favourite best event and cast your vote.</div>
                </>
            ) : (
                <>
                    <div className="eyebrow">Join the celebration</div>
                    <h1>Create your <em>account</em></h1>
                    <div className="sub">Sign up to weigh in on the venue and follow along with the Vote4Me plans.</div>
                </>
            )}
        </>
    );
}