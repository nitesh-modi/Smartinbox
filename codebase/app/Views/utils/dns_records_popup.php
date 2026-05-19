<!-- DNS Records  modal start -->
<div class="modal fade dns_records_modal" id="dns_records_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <button type="button" class="btn_close" data-bs-dismiss="modal">
                <img src="<?= base_url() ?>assets/images/svg/cross.svg" alt="cross">
            </button>
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">DNS Records</h4>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb_20 ai_instruction_accordion_body">
                        <table class="table table-striped">
                                <thead>
                                    <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Correct Data</th>
                                    <th scope="col">Current State</th>
                                    </tr>
                                </thead>
                                <tbody id="dns_tbody">
                                    <!--tr>
                                        <td>example_domain.com</td>
                                        <td>MX</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                    </tr>
                                    <tr>
                                        <td>autodiscover.example_domain.com</td>
                                        <td>CNAME</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                    </tr>
                                    <tr>
                                        <td>_autodiscover._tcpexample_domain.com</td>
                                        <td>SRV</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                        </tr>

                                    <tr>
                                        <td>autoconfig.example_domain.com</td>
                                        <td>CNAME</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>example_domain.com</td>
                                        <td>TXT</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>_dmarc.example_domain.com</td>
                                        <td>TXT</td>
                                        <td>mail.jobsinindore.net</td>
                                        <td>2</td>

                                        </tr>
                                    <tr>
                                        <td>dkim._domainkey.example_domain.com</td>
                                        <td>TXT</td>
                                        <td>v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwJhWSPrCO9p4Kb8jwucrfOIigkY0jRYL31j2rZbt9To/7qFKjYY9E+A4tht5zodQBP3/OjP8ELXPqpiYy/MZ9LzHWvedqplLEx3poNSjtA9v3YL1xVgcViXYZOzXnCHut1Fv6dq+jYnCkyMlRAioL6w43tEYaS089V9RMZuG2LCr4avM2OOpjbSS5RBaLabkE/hsETzZ4OyL50+GdFqQsAGHPLgQQSRp/894NchWVu/GKCWY7Ex/7Vc0QNxSxvo8ngA3TppIIg2dBAJnOUZ4JOo2EsLsHUvY34CsS9N/Cq628GlFfzihRi06n8cvcu1R/MouOr6z1RP+/7tOK7IXJQIDAQAB</td>
                                        <td>2</td>

                                        </tr-->

                                </tbody>
                            </table>
                        </div>
                        <!--ul class="dns-btn-wrap d-flex flex-wrap gap-3">
                            <li>
                                <a href="" class="ai_btn max-width btn50 fw500" >Download</a>
                            </li>
                        </ul-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
