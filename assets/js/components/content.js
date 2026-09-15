function Content({xtraText, xtraLink}){
    return(
        <>
            <div className="content">
                <PageType type="login"/>
                <Form action="dologin.php" method="post" field="1" />
                <div className="switch">{xtraText} <a href={xtraLink}>Create an account</a></div>
            </div>
        </>
    );
}