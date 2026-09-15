function SubmitButton({name,fname,type,classs}){
    return(
        <button name={fname} type={type} className={classs}>{name}</button>
    );
}

function RememberMe({forgetLink}){
    return(
        <div className="row-between">
          <label className="remember"><input name="remember-me" type="checkbox"/> Remember me</label>
          <a href={forgetLink} className="forgot">Forgot password?</a>
        </div>
    );
}

function AndroidViewMenu() {
    return (
        <>
            <div className="and-nav-btn" style={{display:"none"}}>
                <div className="and-btns-cont">
                    <button id="menu-btn">
                        
                    </button>
                    <button id="cancel-btn">
                        
                    </button>
                </div>
            </div>
        </>
    );
}

function AppCount( {count,name} ) {
	return (
		<>
			<div className="ic-dat">
				<span id="n">{count}</span>
				<span id="l">{name}</span>
			</div>
		</>
	);
}

function AboutText({devName, p1,p2}) {
    return(
        <div className="ab-txt">
            <h2>About {devName}</h2>
            <p>
                {p1}
            </p>
            <p>
                {p2}
            </p>
        </div>
    );
}

function AboutImage({srcImg,altImg}) {
    return(
        <div className="ab-img">
            <img src={srcImg} alt={altImg} />
            <div className="ab-icon">
                <button>
                    <FacebookIcon id="" size="30" fill="#fff" />
                </button>
                <button>
                    <TwitterIcon id="" size="30" fill="#fff" />
                </button>
                <button>
                    <GithubIcon id="" size="30" fill="#fff" />
                </button>
                <button>
                    <InstagramIcon id="" size="30" fill="#fff" />
                </button>
            </div>
        </div>
    );
}



function TalentItem({talentName,component}){
	return(
		<div className="tal-item">
			<button>
				{component}
			</button>
			<div className="tal-dat">
				<h4>{talentName} App Development</h4>
				<p>Bring your {(talentName === "Android" || talentName === "android") ? (
					<>
						Mobile
					</>
				) : (
					<>
						{talentName}
					</>
				)} app idea to life.</p>
			</div>
		</div>
	);
}

function StackIcon({component}) {
	return(
		<div className="icons">
			<button>
				{component}
			</button>
		</div>
	);
}