Array
(
    [internalid] => 1000182919
    [email] => dennisdramos@gmail.com
    [user_id] => 138
    [url] => https://my348198.crm.ondemand.com/sap/bc/srt/scs/sap/queryregisteredproductin
    [request] => <?xml version="1.0" encoding="UTF-8"?>
				<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:glob="http://sap.com/xi/SAPGlobal20/Global" xmlns:a2v="http://sap.com/xi/AP/CustomerExtension/BYD/A2VTA">
				   <soapenv:Header/>
				   <soapenv:Body>
					  <glob:RegisteredProductBySerialNumberIdentificationQuery_sync>
						 <RegisteredProductSelectionBySerialNumberIdentification>
							 <!--Search by CurrentOwnerID-->
							<a2v:CurrentOwnerID_6RG8NDPH52IIZXNWXKKIOPFLI>
							   <SelectionByText>
								  <InclusionExclusionCode>I</InclusionExclusionCode>
								  <IntervalBoundaryTypeCode>1</IntervalBoundaryTypeCode>
								  <!--CurrentOwnerID-->
								  <LowerBoundaryName>1000182919</LowerBoundaryName>
							   </SelectionByText>
							</a2v:CurrentOwnerID_6RG8NDPH52IIZXNWXKKIOPFLI>
						 </RegisteredProductSelectionBySerialNumberIdentification>
					  </glob:RegisteredProductBySerialNumberIdentificationQuery_sync>
				   </soapenv:Body>
				</soapenv:Envelope>
    [response] => <soap-env:Envelope xmlns:soap-env="http://schemas.xmlsoap.org/soap/envelope/"><soap-env:Header/><soap-env:Body><n0:RegisteredProductBySerialNumberIdentificationResponse_sync xmlns:n0="http://sap.com/xi/SAPGlobal20/Global" xmlns:prx="urn:sap.com:proxy:LY9:/1SAI/TAEDD86C71E8DDD3E4AC3B0:804"><ProcessingConditions><ReturnedQueryHitsNumberValue>0</ReturnedQueryHitsNumberValue><MoreHitsAvailableIndicator>false</MoreHitsAvailableIndicator></ProcessingConditions></n0:RegisteredProductBySerialNumberIdentificationResponse_sync></soap-env:Body></soap-env:Envelope>
    [response_array] => Array
        (
        )

)
