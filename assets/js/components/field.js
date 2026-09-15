function Field({type,placeholder,isPass}){

    function togglePass(e){
        const pw = document.getElementById('password');
        const showing = pw.type === 'text';
        pw.type = showing ? 'password' : 'text';
        e.target.textContent = showing ? 'Show' : 'Hide';
    }

    return(
        <div className="field">
            {(isPass === true) ? (
                <>
                    <label htmlFor={type.toLowerCase()}>{type}</label>
                    <div className="input-wrap">
                        <input name={type.toLowerCase()} type={type.toLowerCase()} id={type.toLowerCase()} placeholder={placeholder} required />
                        <button type="button" onClick={togglePass} className="toggle-pass" id="toggle-pass">Show</button>
                    </div>
                </>
            ) : (
                <>
                    <label htmlFor={type.toLowerCase()}>{type}</label>
                    <div className="input-wrap">
                        <input name={type.toLowerCase()} type={type.toLowerCase()} id={type.toLowerCase()} placeholder={placeholder} required />
                    </div>
                </>
            )}

           

        </div>
    );
}